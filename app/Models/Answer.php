<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer extends Model
{
    use HasFactory;

    protected $table = 'answers';
    protected $primaryKey = 'answer_id';
    
    protected $fillable = [
        'assessment_id',
        'question_id', 
        'assessment_assessor_id',
        'answer'
    ];

    protected $casts = [
        'answer' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship ke assessment_assessor
    public function assessmentAssessor()
    {
        return $this->belongsTo(AssessmentAssessor::class, 'assessment_assessor_id');
    }

    // Relationship ke question
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    // Relationship ke assessment
    public function assessment()
    {
        return $this->belongsTo(Assessment::class, 'assessment_id');
    }

    // Scope untuk jawaban setuju
    public function scopeSetuju($query)
    {
        return $query->where('answer', true);
    }

    // Scope untuk jawaban tidak setuju
    public function scopeTidakSetuju($query)
    {
        return $query->where('answer', false);
    }
}