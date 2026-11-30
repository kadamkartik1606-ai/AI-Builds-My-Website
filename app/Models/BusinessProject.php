<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'city',
        'category',
        'slug',
        'description',
        'website_url',
        'google_business_url',
        'social_links',
        'status',
    ];

    /**
     * Get the owner of this business project.
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all sources of this business project.
     */
    public function sources(): HasMany
    {
        return $this->hasMany(BusinessSource::class);
    }

    /**
     * Get all facts of this business project.
     */
    public function facts(): HasMany
    {
        return $this->hasMany(BusinessFact::class);
    }

    /**
     * Get all generated website versions.
     */
    public function generatedWebsites(): HasMany
    {
        return $this->hasMany(GeneratedWebsite::class);
    }
}
