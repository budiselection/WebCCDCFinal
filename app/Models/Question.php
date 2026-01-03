<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $table = 'questions';
    protected $primaryKey = 'question_id';
    
    protected $fillable = [
        'teks'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship ke answers
    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    // Scope untuk pertanyaan aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get teks pertanyaan
    public function getPertanyaanAttribute()
    {
        return $this->teks;
    }
}