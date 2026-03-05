<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'site_id', 
        'title', 
        'slug', 
        'category',
        'content', 
        'author',
        'tags',
        'image', 
        'image_caption',
        'is_published'
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
