<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use HasFactory;

    protected $table = 'banners';
    protected $primaryKey = 'banner_id';

    // UBAH MENJADI PUBLIC CONSTANTS
    public const TYPE_BANNER = 'banner';
    public const TYPE_ABOUT_ME = 'about_me';
    public const TYPE_VISI = 'visi';
    public const TYPE_MISI = 'misi';

    protected $fillable = [ 
        'type', 
        'title', 
        'teks', 
        'image_path', 
        'link_url', 
        'is_active', 
        'created_by' 
    ];

    // Relasi
    public function admin()
    {
        return $this->belongsTo(Administrator::class, 'created_by', 'admin_id');
    }
    
    // Scopes yang konsisten
    public function scopeTypeBanner($query)
    {
        return $query->where('type', self::TYPE_BANNER);
    }
    
    public function scopeTypeAboutMe($query)
    {
        return $query->where('type', self::TYPE_ABOUT_ME);
    }
    
      public function scopePartner($query)
    {
        return $query->where('type', 'partner');
    }
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    public function scopeTypeVisi($query)
    {
        return $query->where('type', self::TYPE_VISI);
    }

    public function scopeTypeMisi($query)
    {
        return $query->where('type', self::TYPE_MISI);
    }
}