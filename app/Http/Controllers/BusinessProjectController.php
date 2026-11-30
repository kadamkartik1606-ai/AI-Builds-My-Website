<?php

namespace App\Http\Controllers;

use App\Models\BusinessProject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\VerifiedBusinessProfileService;

class BusinessProjectController extends Controller
{
    /**
     * Display all business projects.
     */
    public function index()
    {
        $projects = BusinessProject::withCount([
            'sources',
            'facts',
        ])->latest()->get();

        return view(
            'business-projects.index',
            compact('projects')
        );
    }

    /**
     * Display business information form.
     */
    public function create()
    {
        return view('business-projects.create');
    }

    /**
     * Store a new business project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string|max:5000',
            'website_url' => 'nullable|url:http,https|max:2048',
            'google_business_url' => 'nullable|url:http,https|max:2048',
            'social_links' => 'nullable|array',
            'social_links.instagram' => 'nullable|url:http,https|max:2048',
            'social_links.facebook' => 'nullable|url:http,https|max:2048',
            'social_links.linkedin' => 'nullable|url:http,https|max:2048',
            'social_links.youtube' => 'nullable|url:http,https|max:2048',
        ]);

        $baseSlug = Str::slug($validated['business_name']);

        if ($baseSlug === '') {
            $baseSlug = 'business';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (BusinessProject::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $project = BusinessProject::create([
            'user_id' => $request->user()?->getAuthIdentifier(),
            'business_name' => $validated['business_name'],
            'city' => $validated['city'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'website_url' => $validated['website_url'] ?? null,
            'google_business_url' => $validated['google_business_url'] ?? null,
            'social_links' => array_filter($validated['social_links'] ?? []),
            'slug' => $slug,
        ]);

        return redirect()
            ->route('business-projects.show', $project)
            ->with('success', 'Business project created successfully!');
    }

    /**
     * Display a specific project and its extracted information.
     */
    /**
 * Display project dashboard and verified profile readiness.
 */

/**
 * Display project dashboard and verified profile readiness.
 */
public function show(
    BusinessProject $businessProject,
    VerifiedBusinessProfileService $profileService
) {

    $businessProject->load([
        'sources' => function ($query) {
            $query->latest();
        },

        'facts' => function ($query) {
            $query->latest();
        },

        'generatedWebsites' => function ($query) {
            $query->orderByDesc('version');
        },
    ]);

    $businessProfile = $profileService->build($businessProject);

    $latestWebsite = $businessProject->generatedWebsites->first();

    return view(
        'business-projects.show',
        compact(
            'businessProject',
            'businessProfile',
            'latestWebsite'
        )
    );
}

}