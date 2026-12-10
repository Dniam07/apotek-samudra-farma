<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'article_category_id',
        'author_id',
        'related_medicine_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'warning_note',
        'read_time',
        'views_count',
        'thumbnail',
        'reviewed_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'read_time' => 'integer',
            'views_count' => 'integer',
            'reviewed_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function relatedMedicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'related_medicine_id');
    }
}
