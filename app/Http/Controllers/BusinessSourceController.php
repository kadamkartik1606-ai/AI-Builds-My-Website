<?php

namespace App\Http\Controllers;

use App\Models\BusinessProject;
use App\Models\BusinessSource;
use App\Services\BusinessFactExtractionService;
use App\Services\BusinessSourceProcessingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BusinessSourceController extends Controller
{
    public function create(BusinessProject $businessProject)
    {
        return view('business-sources.create', compact('businessProject'));
    }

    public function store(
        Request $request,
        BusinessProject $businessProject,
        BusinessSourceProcessingService $processor,
        BusinessFactExtractionService $factExtractor
    ) {
        $validated = $request->validate([
            'source_file' => [
                'nullable',
                'required_without:source_url',
                'prohibited_with:source_url',
                'file',
                'mimes:pdf,docx,txt,jpg,jpeg,png,webp',
                'max:10240',
            ],
            'source_url' => [
                'nullable',
                'required_without:source_file',
                'prohibited_with:source_file',
                'url:http,https',
                'max:2048',
            ],
        ]);

        if (!empty($validated['source_url'])) {
            $url = $validated['source_url'];
            if (!$this->isSafePublicUrl($url)) {
                return back()->withErrors([
                    'source_url' => 'Use a publicly accessible website URL. Local, private-network and unresolved hosts are blocked.',
                ])->withInput();
            }

            $source = $businessProject->sources()->create([
                'source_type' => 'website',
                'source_url' => $url,
                'mime_type' => 'text/html',
                'processing_status' => 'pending',
                'source_metadata' => ['import_method' => 'public_url'],
            ]);

            try {
                $content = $processor->extractUrl($url);
                $source->update([
                    'extracted_content' => $content,
                    'processing_status' => 'processed',
                    'processing_error' => null,
                ]);
            } catch (Throwable $exception) {
                report($exception);
                $source->update([
                    'processing_status' => 'failed',
                    'processing_error' => $exception->getMessage(),
                ]);
                return redirect()->route('business-projects.show', $businessProject)
                    ->with('warning', 'The URL was saved, but page extraction failed. Some sites block automated access or render content with JavaScript.');
            }

            return $this->extractAndSaveFacts($source, $content, $businessProject, $factExtractor);
        }

        $file = $validated['source_file'];
        $filePath = $file->store("business-sources/{$businessProject->id}", 'local');
        $isImage = str_starts_with((string) $file->getMimeType(), 'image/');

        try {
            $source = $businessProject->sources()->create([
                'source_type' => $isImage ? 'image' : 'file',
                'file_path' => $filePath,
                'original_filename' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size_bytes' => $file->getSize(),
                'processing_status' => $isImage ? 'processed' : 'pending',
                'source_metadata' => [
                    'extension' => strtolower($file->getClientOriginalExtension()),
                ],
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($filePath);
            throw $exception;
        }

        if ($isImage) {
            return redirect()->route('business-projects.show', $businessProject)
                ->with('success', 'Business photo uploaded successfully and added to the website gallery.');
        }

        try {
            $content = $processor->extract($source);
            if (trim($content) === '') {
                throw new \RuntimeException('No readable text found in the document.');
            }
            $source->update([
                'extracted_content' => $content,
                'processing_status' => 'processed',
                'processing_error' => null,
            ]);
        } catch (Throwable $exception) {
            report($exception);
            $source->update([
                'processing_status' => 'failed',
                'processing_error' => $exception->getMessage(),
            ]);
            return redirect()->route('business-projects.show', $businessProject)
                ->with('warning', 'File uploaded, but text extraction failed. Please check the file format and parser dependencies.');
        }

        return $this->extractAndSaveFacts($source, $content, $businessProject, $factExtractor);
    }

    /** Serve only image sources belonging to the route's business project. */
    public function image(BusinessProject $businessProject, BusinessSource $businessSource)
    {
        abort_unless(
            (int) $businessSource->business_project_id === (int) $businessProject->id
            && $businessSource->source_type === 'image'
            && $businessSource->processing_status === 'processed'
            && $businessSource->file_path
            && Storage::disk('local')->exists($businessSource->file_path),
            404
        );

        return Storage::disk('local')->response(
            $businessSource->file_path,
            $businessSource->original_filename,
            [
                'Content-Type' => $businessSource->mime_type ?: 'application/octet-stream',
                'Cache-Control' => 'public, max-age=3600',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    private function extractAndSaveFacts(
        BusinessSource $source,
        string $content,
        BusinessProject $businessProject,
        BusinessFactExtractionService $factExtractor
    ) {
        try {
            $factCount = $factExtractor->extract($source, $content);
        } catch (Throwable $exception) {
            report($exception);
            return redirect()->route('business-projects.show', $businessProject)
                ->with('warning', 'Text was extracted successfully, but AI business-fact extraction failed.');
        }

        $message = $factCount > 0
            ? "Source processed successfully; {$factCount} business facts were extracted for review."
            : 'Source text was extracted, but no labelled business facts were identified.';

        return redirect()->route('business-projects.show', $businessProject)
            ->with('success', $message);
    }

    /** Block local/private destinations to reduce server-side request forgery risk. */
    private function isSafePublicUrl(string $url): bool
    {
        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower(rtrim($parts['host'] ?? '', '.'));

        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        if (
            $host === 'localhost'
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.internal')
        ) {
            return false;
        }

        $addresses = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $addresses[] = $host;
        } else {
            if (function_exists('dns_get_record')) {
                $records = @dns_get_record($host, DNS_A | DNS_AAAA) ?: [];
                foreach ($records as $record) {
                    if (!empty($record['ip'])) $addresses[] = $record['ip'];
                    if (!empty($record['ipv6'])) $addresses[] = $record['ipv6'];
                }
            }
            if (!$addresses && function_exists('gethostbynamel')) {
                $addresses = @gethostbynamel($host) ?: [];
            }
        }

        if (!$addresses) return false;

        foreach (array_unique($addresses) as $address) {
            if (!filter_var(
                $address,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            )) {
                return false;
            }
        }

        return true;
    }
}
