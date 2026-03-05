<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'title',
        'url',
        'type',
        'is_active',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}