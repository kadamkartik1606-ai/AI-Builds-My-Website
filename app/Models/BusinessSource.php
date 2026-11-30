<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_project_id',
        'source_type',
        'source_url',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size_bytes',
        'extracted_content',
        'processing_status',
        'processing_error',
        'source_metadata',
    ];

    protected function casts(): array
    {
        return [
            'source_metadata' => 'array',
        ];
    }

    /**
     * A source belongs to one business project.
     */
    public function businessProject(): BelongsTo
    {
        return $this->belongsTo(BusinessProject::class);
    }

    /**
     * A source can provide multiple business facts.
     */
    public function facts(): HasMany
    {
        return $this->hasMany(BusinessFact::class);
    }
}
