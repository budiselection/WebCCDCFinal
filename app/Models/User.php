<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table      = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'username', 'email', 'password', 'role', 'otp_code', 'is_active','no_hp','otp_expires_at','nim',              // <--- tambahkan ini
        'gender',           
        'alamat',           
        'jurusan',          
        'graduation_year',
        'profile'  
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $casts   = [
        'deleted_at' => 'datetime', 
        'otp_expires_at' => 'datetime',
    ];
    protected $dates   = ['deleted_at'];
    public function achievements()
    {
        return $this->hasMany(Achievement::class, 'user_id', 'user_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'skill_user', 'user_id', 'skill_id')->withTimestamps();
    }
     // Tambahkan relationship ke tracer answers
    public function tracerAnswers()
    {
        return $this->hasMany(TracerQuestionAnswer::class, 'user_id', 'user_id');
    }

    // Helper untuk cek sudah isi tracer study
    public function hasCompletedTracerStudy()
    {
        return $this->tracerAnswers()->count() > 0;
    }
    public function scopeSearch($q, $keyword){
         return $q->where('name', 'like', "%{$keyword}%")->orWhere('job_title', 'like', "%{$keyword}%");
    }

    public function scopePopular($q){
        return $q->withCount('likedProjects')->orderBy('liked_projects_count', 'desc');
    }

    public function scopeMostProjects($q){
     return $q->withCount('achievements')->orderBy('achievements_count', 'desc');
    }
    public function likedProjects()
    {
        return $this->hasManyThrough(
            ProjectLike::class,
            Achievement::class,
            'user_id',
            'achievement_id',
            'user_id',
            'id'
        );
    }

// Tambahkan method untuk like count yang benar
    public function getTotalLikesAttribute()
    {
        return $this->achievements()->withCount('likes')->get()->sum('likes_count');
    }

    // Relationship ke assessments (sebagai mahasiswa)
    public function assessments()
    {
        return $this->hasMany(Assessment::class, 'user_id');
    }

    // Relationship ke assessors (jika sebagai penilai)
    public function assessor()
    {
        return $this->hasOne(Assessor::class, 'user_id');
    }
}