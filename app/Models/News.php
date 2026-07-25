<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'news';

    // Primary key
    protected $primaryKey = 'news_id';

    // Kolom yang bisa diisi - TAMBAH 'slug'
    protected $fillable = [
        'title',
        'slug',
        'category',
        'content',
        'image_path',
        'is_published',
        'created_by', 
    ];

    // Kolom yang di-cast
    protected $casts = [
        'is_published' => 'boolean',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // Auto generate slug ketika membuat data baru
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($news) {
            // Pastikan slug selalu di-generate
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
                
                // Handle duplicate slugs
                $originalSlug = $news->slug;
                $count = 1;
                while (static::where('slug', $news->slug)->exists()) {
                    $news->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
        
        // Update slug ketika title diupdate
        static::updating(function ($news) {
            if ($news->isDirty('title')) {
                $news->slug = Str::slug($news->title);
                
                // Handle duplicate slugs
                $originalSlug = $news->slug;
                $count = 1;
                while (static::where('slug', $news->slug)->where('news_id', '!=', $news->news_id)->exists()) {
                    $news->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
    }
    
    // Helper function untuk calculate read time
    public function getReadTime()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200);
        return max(1, $minutes);
    }
    
    // Route key untuk model binding
    // public function getRouteKeyName()
    // {
    //     return 'slug';
    // }

    // Relasi ke Administrator (news dibuat oleh admin)
    public function administrator()
    {
        return $this->belongsTo(Administrator::class, 'created_by', 'admin_id');
    }

    // Scope untuk konten published
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    // Scope by category
    public function scopeByCategory($query, $category)
    {
        if ($category && $category != 'Semua') {
            return $query->where('category', $category);
        }
        return $query;
    }

    // Accessor untuk thumbnail image
    public function getThumbnailAttribute()
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }
}