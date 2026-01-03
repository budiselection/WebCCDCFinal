<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MinibootcampEvent extends Model
{
    use HasFactory;

    protected $table = 'minibootcamp_event';
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'judul','deskripsi','foto_path','lokasi','tgl_mulai','tgl_selesai',
        'kuota','is_online','is_published','created_by'
    ];

    // Relasi
    public function admin()
    {
        return $this->belongsTo(Administrator::class, 'created_by', 'admin_id');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class, 'event_id', 'event_id');
    }
    
}