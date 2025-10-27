<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

     protected $table = 'tags';

    protected $fillable = ['name', 'slug'];

    // Automatically generate slug from name
    protected static function booted()
    {
        static::creating(function ($tag) {
            $tag->slug = Str::slug($tag->name);
        });

        static::updating(function ($tag) {
            $tag->slug = Str::slug($tag->name);
        });
    }

    // Use slug for route model binding
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Relation to blogs
  
    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_tag')->withTimestamps();
    }
}
