<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Achievement extends Model
{
    use HasFactory;
    
    protected $table = 'achievements';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id', 'title', 'semester', 'description', 'link'
    ];

   public function likes()
{
    return $this->hasMany(ProjectLike::class, 'achievement_id');
}

public function isLikedByUser()
{
    if (!auth::check()) return false;
    
    return $this->likes()
        ->where('user_id', auth::id())
        ->exists();
}

    // Hitung total likes - versi optimized
    public function likesCount()
    {
        // Jika sudah di-load dengan withCount, gunakan property
        if (isset($this->likes_count)) {
            return $this->likes_count;
        }
        
        // Jika tidak, hitung manual
        return $this->likes()->count();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTagsArrayAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function setTagsArrayAttribute($value)
    {
        $this->attributes['tags_array'] = json_encode($value);
    }
}