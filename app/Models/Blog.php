<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'excerpt',
        'content',
        'user_id',
        'feature_image',
        'published_at',   
        'status', 
    ];

public function comments()
{
    return $this->hasMany(Comment::class)->with('user')->orderBy('created_at', 'desc');
}
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag')->withTimestamps();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($blog) {
            // Store the tags before detaching
            $tags = $blog->tags;

            // Remove pivot entries
            $blog->tags()->detach();

            // Delete tags that are no longer linked to any blog
            foreach ($tags as $tag) {
                if ($tag->blogs()->count() === 0) {
                    $tag->delete();
                }
            }
        });
    }
    protected $casts = [
    'published_at' => 'datetime',
];

public function scopePublished($query)
{
    return $query->where('status', 'published')
                 ->whereNotNull('published_at')
                 ->where('published_at', '<=', now());
}
}
