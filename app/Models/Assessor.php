<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Assessor extends Model
{
    use HasFactory;

    protected $table = 'assessors';
    protected $primaryKey = 'assessor_id';
    
    protected $fillable = [
        'nama',
        'role', 
        'email'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship ke assessment_assessors
    public function assessmentAssessors()
    {
        return $this->hasMany(AssessmentAssessor::class, 'assessor_id');
    }

    // Scope untuk filter role
    public function scopeDosen($query)
    {
        return $query->where('role', 'dosen');
    }

    public function scopeMentor($query)
    {
        return $query->where('role', 'mentor');
    }
}