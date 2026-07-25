<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
   use HasFactory;

    protected $table = 'skills';
    protected $primaryKey = 'skill_id';

    protected $fillable = [
        'name',
        'type',
    ];

    // relasi ke user (many-to-many)
    public function users()
    {
        return $this->belongsToMany(User::class, 'skill_user', 'skill_id', 'user_id')
                    ->withTimestamps();
    }
     public function scopeHard($query)
    {
        return $query->where('type', 'hard');
    }
    
    public function scopeSoft($query)
    {
        return $query->where('type', 'soft');
    }
}