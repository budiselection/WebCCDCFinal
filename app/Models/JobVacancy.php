<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobVacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancy';
    protected $primaryKey = 'job_id';
    
    // TAMBAHKAN INI - Casting untuk tanggal
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_published' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // Atau alternatif (kalau pake Laravel versi lama):
    // protected $dates = [
    //     'tanggal_mulai',
    //     'tanggal_selesai',
    //     'created_at',
    //     'updated_at',
    // ];

    const STATUS_DRAFT = 0;
    const STATUS_PUBLISHED = 1;
    const STATUS_CLOSED = 2;
    
    // Map status untuk konversi
    const STATUS_MAP = [
        'draft' => self::STATUS_DRAFT,
        'published' => self::STATUS_PUBLISHED,
        'closed' => self::STATUS_CLOSED,
    ];
    
    const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_PUBLISHED => 'Published',
        self::STATUS_CLOSED => 'Closed',
    ];
    
    const STATUS_CLASSES = [
        self::STATUS_DRAFT => 'bg-gray-100 text-gray-700',
        self::STATUS_PUBLISHED => 'bg-green-100 text-green-700',
        self::STATUS_CLOSED => 'bg-red-100 text-red-700',
    ];

    protected $fillable = [
        'judul','deskripsi','requirement','foto_path','lokasi','tipe','jurusan',
        'tanggal_mulai','tanggal_selesai','company_name','company_email','company_phone',
        'is_published','created_by','salary'
    ];

    // Relasi
    public function admin()
    {
        return $this->belongsTo(Administrator::class, 'created_by', 'admin_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id', 'job_id');
    }
    
    public function getStatusLabelAttribute()
    {
        return self::STATUS_LABELS[$this->is_published] ?? 'Unknown';
    }
    
    // Accessor untuk mendapatkan class status
    public function getStatusClassAttribute()
    {
        return self::STATUS_CLASSES[$this->is_published] ?? 'bg-gray-100';
    }
}