<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssessmentAssessor extends Model
{
   use HasFactory;

    protected $table = 'assessment_assessors';
    
    protected $fillable = [
        'assessment_id',
        'assessor_id',
        'token',
        'has_responded',
        'responded_at'
    ];

    protected $casts = [
        'has_responded' => 'boolean',
        'responded_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Relationship ke assessment
    public function assessment()
    {
        return $this->belongsTo(Assessment::class, 'assessment_id');
    }

    // Relationship ke assessor
    public function assessor()
    {
        return $this->belongsTo(Assessor::class, 'assessor_id');
    }

    // Relationship ke answers
    public function answers()
    {
        return $this->hasMany(Answer::class, 'assessment_assessor_id');
    }

    // Cek apakah sudah mengisi
    public function hasCompleted()
    {
        return $this->has_responded;
    }

    // Scope untuk yang belum diisi
    public function scopePending($query)
    {
        return $query->where('has_responded', false);
    }

    // Scope untuk yang sudah diisi
    public function scopeCompleted($query)
    {
        return $query->where('has_responded', true);
    }
}