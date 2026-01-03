<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // penting untuk auth
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Administrator extends Authenticatable
{
    use  HasFactory, Notifiable, SoftDeletes;

    protected $table = 'administrators';
    protected $primaryKey = 'admin_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'no_pegawai',
        'gender',
        'email',
        'no_hp',
        'alamat',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $dates = [
        'deleted_at'
    ];
    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class, 'created_by');
    }

    public function news()
    {
        return $this->hasMany(News::class, 'created_by');
    }

    public function banners()
    {
        return $this->hasMany(Banner::class, 'created_by');
    }
}