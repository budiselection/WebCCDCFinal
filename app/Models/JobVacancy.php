<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobVacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancy';
    protected $primaryKey = 'job_id';

    protected $fillable = [
        'judul','deskripsi','requirement','foto_path','lokasi','tipe','jurusan',
        'tanggal_mulai','tanggal_selesai','company_name','company_email','company_phone',
        'is_published','created_by'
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
}