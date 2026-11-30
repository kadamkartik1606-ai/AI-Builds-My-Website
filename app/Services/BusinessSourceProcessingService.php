<?php

namespace App\Services;

use App\Models\BusinessSource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use PhpOffice\PhpWord\IOFactory;
use Smalot\PdfParser\Config;
use Smalot\PdfParser\Parser;

class BusinessSourceProcessingService
{
    public function extract(BusinessSource $source): string
    {
        $disk = Storage::disk('local');

        if (!$source->file_path || !$disk->exists($source->file_path)) {
            throw new RuntimeException('Source file not found in storage.');
        }

        $absolutePath = $disk->path($source->file_path);

        $extension = strtolower(
            pathinfo($source->original_filename, PATHINFO_EXTENSION)
        );

        $content = match ($extension) {
            'txt' => $disk->get($source->file_path),
            'pdf' => $this->extractPdf($absolutePath),
            'docx' => $this->extractDocx($absolutePath),
            default => throw new RuntimeException('Unsupported file format.'),
        };

        return trim($content);
    }

    /**
     * Download and extract readable text from a publicly accessible page URL.
     * Redirects are disabled so an untrusted link cannot redirect this server
     * to an internal address. The controller performs public-host validation.
     */
    public function extractUrl(string $url): string
    {
        $response = Http::connectTimeout(5)
            ->timeout(20)
            ->withHeaders([
                'User-Agent' => 'AIBuildsMyWebsite/1.0 (+business website content import)',
                'Accept' => 'text/html,application/xhtml+xml,text/plain;q=0.9',
            ])
            ->withOptions(['allow_redirects' => false])
            ->get($url);

        if (!$response->successful()) {
            throw new RuntimeException(
                'The website did not return a successful response. Redirect links and blocked pages are not supported.'
            );
        }

        $contentType = strtolower((string) $response->header('Content-Type'));
        if (
            !str_contains($contentType, 'text/html')
            && !str_contains($contentType, 'application/xhtml+xml')
            && !str_contains($contentType, 'text/plain')
        ) {
            throw new RuntimeException('The supplied URL is not an HTML or plain-text page.');
        }

        $html = substr($response->body(), 0, 2_000_000);
        $html = preg_replace('~<(script|style|noscript|svg|iframe)\b[^>]*>.*?</\1>~is', ' ', $html) ?? $html;
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\t ]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s*\n\s*/u', "\n", $text) ?? $text;
        $text = trim(preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text);

        if ($text === '') {
            throw new RuntimeException('No readable text was found on the supplied page.');
        }

        return function_exists('mb_substr')
            ? mb_substr($text, 0, 80000)
            : substr($text, 0, 80000);
    }


    private function extractPdf(string $path): string
    {
        $config = new Config();

        $config->setDecodeMemoryLimit(100 * 1024 * 1024);

        $parser = new Parser([], $config);

        $document = $parser->parseFile($path);

        return $document->getText();
    }

    private function extractDocx(string $path): string
    {
        $document = IOFactory::load($path, 'Word2007');

        $sections = [];

        foreach ($document->getSections() as $section) {
            $text = $this->extractElements($section->getElements());

            if (trim($text) !== '') {
                $sections[] = $text;
            }
        }

        return implode("\n\n", $sections);
    }

    private function extractElements(array $elements): string
    {
        $parts = [];

        foreach ($elements as $element) {

            if (method_exists($element, 'getText')) {
                $text = $element->getText();

                if (is_string($text) && trim($text) !== '') {
                    $parts[] = $text;
                    continue;
                }
            }

            if (method_exists($element, 'getRows')) {
                foreach ($element->getRows() as $row) {
                    foreach ($row->getCells() as $cell) {
                        $cellText = $this->extractElements(
                            $cell->getElements()
                        );

                        if ($cellText !== '') {
                            $parts[] = $cellText;
                        }
                    }
                }

                continue;
            }

            if (method_exists($element, 'getElements')) {
                $nestedText = $this->extractElements(
                    $element->getElements()
                );

                if ($nestedText !== '') {
                    $parts[] = $nestedText;
                }
            }
        }

        return implode("\n", $parts);
    }
}
