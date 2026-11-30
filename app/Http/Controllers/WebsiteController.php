<?php

namespace App\Http\Controllers;

use App\Models\BusinessProject;
use App\Models\GeneratedWebsite;
use App\Services\VerifiedBusinessProfileService;
use App\Services\WebsiteGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class WebsiteController extends Controller
{
    /**
     * Generate a complete website using verified business information.
     */
    public function generate(
        BusinessProject $businessProject,
        VerifiedBusinessProfileService $profileService,
        WebsiteGenerationService $websiteGenerator
    ) {

        $businessProfile = $profileService->build($businessProject);

        if (!$businessProfile['can_generate']) {

            return redirect()
                ->route('business-projects.show', $businessProject)
                ->with(
                    'warning',
                    'Website generation is unavailable. Please approve required information and resolve required conflicts.'
                );
        }

        try {

            $websiteContent = $websiteGenerator->generate(
                $businessProject,
                $businessProfile['profile']
            );

            $website = $this->saveDraftVersion(
                $businessProject,
                $websiteContent
            );

            return redirect()
                ->route('websites.preview', [
                    'businessProject' => $businessProject->id,
                    'generatedWebsite' => $website->id,
                ])
                ->with(
                    'success',
                    "Website generated successfully as version {$website->version}."
                );

        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->route('business-projects.show', $businessProject)
                ->with(
                    'warning',
                    'Website generation failed. Please check the Laravel log for the technical error.'
                );
        }
    }


    /**
     * Display the website editor.
     */
    public function edit(
        BusinessProject $businessProject,
        GeneratedWebsite $generatedWebsite
    ) {

        $this->ensureWebsiteBelongsToProject(
            $businessProject,
            $generatedWebsite
        );

        $content = $generatedWebsite->website_content;

        if (!is_array($content) || empty($content)) {
            abort(404, 'Website content is unavailable.');
        }

        return view(
            'websites.edit',
            compact(
                'businessProject',
                'generatedWebsite',
                'content'
            )
        );
    }


    /**
     * Save user edits as a new draft version.
     */
    public function update(
        Request $request,
        BusinessProject $businessProject,
        GeneratedWebsite $generatedWebsite
    ) {

        $this->ensureWebsiteBelongsToProject(
            $businessProject,
            $generatedWebsite
        );

        $validated = $request->validate([

            'site_title' => 'required|string|max:150',
            'business_description' => 'nullable|string|max:2000',

            'tagline' => 'nullable|string|max:180',
            'hero_title' => 'required|string|max:180',
            'hero_description' => 'required|string|max:1000',
            'cta_label' => 'required|string|max:60',

            'about_heading' => 'required|string|max:150',
            'about_text' => 'nullable|string|max:5000',

            'services_heading' => 'required|string|max:150',
            'services' => 'required|array|min:1|max:12',
            'services.*.title' => 'required|string|max:100',
            'services.*.description' => 'required|string|max:500',

            'contact_heading' => 'required|string|max:150',
            'contact_message' => 'nullable|string|max:1000',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:40',

            'location' => 'nullable|string|max:255',
            'opening_hours' => 'nullable|string|max:500',
            'pricing_information' => 'nullable|string|max:1500',

            'footer_text' => 'nullable|string|max:500',

        ]);

        $currentContent = $generatedWebsite->website_content ?? [];

        $validated['services'] = array_values(
            $validated['services']
        );

        $updatedContent = array_replace(
            $currentContent,
            $validated
        );

        try {

            $newWebsite = $this->saveDraftVersion(
                $businessProject,
                $updatedContent
            );

            return redirect()
                ->route('websites.preview', [
                    'businessProject' => $businessProject->id,
                    'generatedWebsite' => $newWebsite->id,
                ])
                ->with(
                    'success',
                    "Your changes were saved as version {$newWebsite->version}."
                );

        } catch (Throwable $exception) {

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'warning',
                    'Your changes could not be saved. Please check the Laravel log.'
                );
        }
    }


    /**
     * Regenerate one selected website section.
     */
    public function regenerateSection(
        Request $request,
        BusinessProject $businessProject,
        GeneratedWebsite $generatedWebsite,
        WebsiteGenerationService $websiteGenerator
    ) {

        $this->ensureWebsiteBelongsToProject(
            $businessProject,
            $generatedWebsite
        );

        $validated = $request->validate([

            'section' => [
                'required',
                'in:hero,about,services,contact,footer',
            ],

            'instructions' => [
                'nullable',
                'string',
                'max:500',
            ],

        ]);

        /*
         * Refresh the exact source version from the database.
         * Do not use any other website version as a base.
         */
        $sourceWebsite = GeneratedWebsite::query()
            ->where('business_project_id', $businessProject->id)
            ->findOrFail($generatedWebsite->id);

        $currentContent = $sourceWebsite->website_content;

        if (!is_array($currentContent) || empty($currentContent)) {
            abort(404, 'Website content is unavailable.');
        }

        /*
         * Strict field whitelist for each section.
         */
        $sectionFields = [

            'hero' => [
                'tagline',
                'hero_title',
                'hero_description',
                'cta_label',
            ],

            'about' => [
                'about_heading',
                'about_text',
            ],

            'services' => [
                'services_heading',
                'services',
            ],

            'contact' => [
                'contact_heading',
                'contact_message',
            ],

            'footer' => [
                'footer_text',
            ],

        ];

        $section = $validated['section'];

        $allowedKeys = $sectionFields[$section];

        try {

            // Request only the selected section from Gemini.
            $sectionContent = $websiteGenerator->regenerateSection(
                $businessProject,
                $currentContent,
                $section,
                $validated['instructions'] ?? null
            );

            if (!is_array($sectionContent)) {
                throw new RuntimeException(
                    'The regenerated section response is invalid.'
                );
            }

            /*
             * Reject any unexpected fields returned by the AI service.
             */
            $unexpectedKeys = array_diff(
                array_keys($sectionContent),
                $allowedKeys
            );

            if (!empty($unexpectedKeys)) {
                throw new RuntimeException(
                    'AI returned fields outside the selected section. '
                    . 'No website version was saved.'
                );
            }

            /*
             * Require every field belonging to the selected section.
             */
            $missingKeys = array_diff(
                $allowedKeys,
                array_keys($sectionContent)
            );

            if (!empty($missingKeys)) {
                throw new RuntimeException(
                    'AI returned incomplete section content. '
                    . 'No website version was saved.'
                );
            }

            /*
             * Start with the exact source content.
             * Update only explicitly allowed fields.
             */
            $updatedContent = $currentContent;

            foreach ($allowedKeys as $key) {
                $updatedContent[$key] = $sectionContent[$key];
            }

            /*
             * Verify preservation before database save.
             */
            $this->assertOtherSectionsUnchanged(
                $currentContent,
                $updatedContent,
                $allowedKeys
            );

            /*
             * Save and verify inside one database transaction.
             * If verification fails, transaction rolls back.
             */
            $newWebsite = $this->saveRegeneratedDraftVersion(
                $businessProject,
                $currentContent,
                $updatedContent,
                $allowedKeys
            );

            return redirect()
                ->route('websites.preview', [
                    'businessProject' => $businessProject->id,
                    'generatedWebsite' => $newWebsite->id,
                ])
                ->with(
                    'success',
                    ucfirst($section)
                    . " section regenerated successfully. "
                    . "Saved as version {$newWebsite->version}."
                );

        } catch (Throwable $exception) {

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'warning',
                    'Section regeneration failed. No new version was saved. Please check the Laravel log.'
                );
        }
    }


    /**
     * Compare original and updated content.
     * Every non-selected field must remain exactly the same.
     */
    private function assertOtherSectionsUnchanged(
        array $originalContent,
        array $updatedContent,
        array $allowedKeys
    ): void {

        $allKeys = array_unique(
            array_merge(
                array_keys($originalContent),
                array_keys($updatedContent)
            )
        );

        foreach ($allKeys as $key) {

            if (in_array($key, $allowedKeys, true)) {
                continue;
            }

            $originalValue = $originalContent[$key] ?? null;
            $updatedValue = $updatedContent[$key] ?? null;

            if ($originalValue !== $updatedValue) {

                throw new RuntimeException(
                    "Unexpected modification detected in website field: {$key}"
                );
            }
        }
    }


    /**
     * Save a regenerated section as a new version.
     * Re-check saved JSON before committing the transaction.
     */
    private function saveRegeneratedDraftVersion(
        BusinessProject $businessProject,
        array $originalContent,
        array $updatedContent,
        array $allowedKeys
    ): GeneratedWebsite {

        return DB::transaction(function () use (
            $businessProject,
            $originalContent,
            $updatedContent,
            $allowedKeys
        ) {

            $latest = GeneratedWebsite::query()
                ->where('business_project_id', $businessProject->id)
                ->orderByDesc('version')
                ->lockForUpdate()
                ->first();

            $nextVersion = ($latest?->version ?? 0) + 1;

            $website = $businessProject->generatedWebsites()->create([

                'website_content' => $updatedContent,

                'version' => $nextVersion,

                'status' => 'draft',

                'public_slug' => null,

                'published_at' => null,

            ]);

            // Read the actual persisted JSON back from MySQL.
            $savedWebsite = $website->fresh();

            if (!$savedWebsite) {
                throw new RuntimeException(
                    'Generated website could not be read after saving.'
                );
            }

            $savedContent = $savedWebsite->website_content;

            if (!is_array($savedContent)) {
                throw new RuntimeException(
                    'Saved website content is invalid.'
                );
            }

            // Do not commit if any unrelated field changed.
            $this->assertOtherSectionsUnchanged(
                $originalContent,
                $savedContent,
                $allowedKeys
            );

            // Verify selected fields were actually persisted.
            foreach ($allowedKeys as $key) {

                if (
                    ($savedContent[$key] ?? null)
                    !== ($updatedContent[$key] ?? null)
                ) {
                    throw new RuntimeException(
                        "Regenerated field could not be verified: {$key}"
                    );
                }
            }

            return $savedWebsite;
        });
    }


    /** Publish a specific version and assign it a stable public slug. */
    public function publish(
        BusinessProject $businessProject,
        GeneratedWebsite $generatedWebsite
    ) {
        $this->ensureWebsiteBelongsToProject($businessProject, $generatedWebsite);

        $publishedWebsite = DB::transaction(function () use ($businessProject, $generatedWebsite) {
            $website = GeneratedWebsite::query()
                ->where('business_project_id', $businessProject->id)
                ->lockForUpdate()
                ->findOrFail($generatedWebsite->id);

            if (!is_array($website->website_content) || empty($website->website_content)) {
                abort(422, 'This website version has no content to publish.');
            }

            $slug = $website->public_slug ?: Str::slug(
                $businessProject->business_name . '-v' . $website->version . '-' . $website->id
            );
            if ($slug === '') {
                $slug = 'business-website-' . $website->id;
            }

            $website->status = 'published';
            $website->public_slug = $slug;
            $website->published_at = now();
            $website->save();

            return $website->fresh();
        });

        return redirect()
            ->route('websites.preview', [
                'businessProject' => $businessProject->id,
                'generatedWebsite' => $publishedWebsite->id,
            ])
            ->with('success', 'Website published successfully.')
            ->with('public_url', route('websites.public', ['slug' => $publishedWebsite->public_slug]));
    }


    /** Render a published website without builder controls. */
    public function publicShow(string $slug)
    {
        $generatedWebsite = GeneratedWebsite::query()
            ->where('public_slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $businessProject = $generatedWebsite->businessProject;
        $content = $generatedWebsite->website_content;

        if (!$businessProject || !is_array($content) || empty($content)) {
            abort(404);
        }

        $businessImages = $businessProject->sources()
            ->where('source_type', 'image')
            ->where('processing_status', 'processed')
            ->latest()
            ->get();

        $isPublic = true;

        return view(
            'websites.preview',
            compact('businessProject', 'generatedWebsite', 'content', 'businessImages', 'isPublic')
        );
    }


    /**
     * Display website preview.
     */
    public function preview(
        BusinessProject $businessProject,
        GeneratedWebsite $generatedWebsite
    ) {

        $this->ensureWebsiteBelongsToProject(
            $businessProject,
            $generatedWebsite
        );

        $content = $generatedWebsite->website_content;

        if (!is_array($content) || empty($content)) {
            abort(404, 'Website content is unavailable.');
        }

        $businessImages = $businessProject->sources()
            ->where('source_type', 'image')
            ->where('processing_status', 'processed')
            ->latest()
            ->get();

        $isPublic = false;

        return view(
            'websites.preview',
            compact('businessProject', 'generatedWebsite', 'content', 'businessImages', 'isPublic')
        );
    }


    /**
     * Save a normal edited or generated website draft.
     */
    private function saveDraftVersion(
        BusinessProject $businessProject,
        array $content
    ): GeneratedWebsite {

        return DB::transaction(function () use (
            $businessProject,
            $content
        ) {

            $latest = GeneratedWebsite::query()
                ->where('business_project_id', $businessProject->id)
                ->orderByDesc('version')
                ->lockForUpdate()
                ->first();

            $nextVersion = ($latest?->version ?? 0) + 1;

            return $businessProject->generatedWebsites()->create([

                'website_content' => $content,

                'version' => $nextVersion,

                'status' => 'draft',

                'public_slug' => null,

                'published_at' => null,

            ]);
        });
    }


    /**
     * Prevent access to another project's website.
     */
    private function ensureWebsiteBelongsToProject(
        BusinessProject $businessProject,
        GeneratedWebsite $generatedWebsite
    ): void {

        abort_unless(
            (int) $generatedWebsite->business_project_id
                === (int) $businessProject->id,
            404
        );
    }
}
