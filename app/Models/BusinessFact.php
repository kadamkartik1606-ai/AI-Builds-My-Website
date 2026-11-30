<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessFact extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_project_id',
        'business_source_id',
        'fact_key',
        'fact_value',
        'source_name',
        'source_url',
        'confirmation_status',
    ];

    public function businessProject(): BelongsTo
    {
        return $this->belongsTo(BusinessProject::class);
    }

    public function businessSource(): BelongsTo
    {
        return $this->belongsTo(BusinessSource::class);
    }
}
