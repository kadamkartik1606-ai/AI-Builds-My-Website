<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedWebsite extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_project_id',
        'website_content',
        'version',
        'status',
        'public_slug',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'website_content' => 'array',
            'version' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function businessProject(): BelongsTo
    {
        return $this->belongsTo(BusinessProject::class);
    }
}
