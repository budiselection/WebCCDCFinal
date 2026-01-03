<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobApplication extends Model
{
     use HasFactory;

    protected $table = 'job_applications';
    protected $primaryKey = 'application_id';

    protected $fillable = [
        'user_id','job_id','cv_path','status','coverletter_path'
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function job()
    {
        return $this->belongsTo(JobVacancy::class, 'job_id', 'job_id');
    }
}