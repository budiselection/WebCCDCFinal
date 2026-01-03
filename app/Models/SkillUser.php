<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillUser extends Model
{
     use HasFactory;

    protected $table = 'skill_user';
    protected $primaryKey = 'skilluser_id';
    public $timestamps = false; // ubah ke true kalau mau pakai created_at & updated_at

    protected $fillable = [
        'user_id',
        'skill_id',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Skill
    public function skill()
    {
        return $this->belongsTo(Skill::class, 'skill_id');
    }
}