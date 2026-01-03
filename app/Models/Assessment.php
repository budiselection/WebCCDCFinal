<?php

namespace App\Models;

use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Controllers\AssessmentResultController;

class Assessment extends Model
{
     use HasFactory;

    protected $table = 'assessments';
    protected $primaryKey = 'assessment_id';
    
    protected $fillable = [
        'user_id',
        'status_magang',
        'status',
        'completed_at',
        'parent_assessment_id', 
        'is_retry',               
        'retry_reason',         
        'retry_status'          
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
        'is_retry'     => 'boolean',
    ];

    // Relationship ke user (mahasiswa)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship ke assessment_assessors
    public function assessmentAssessors()
    {
        return $this->hasMany(AssessmentAssessor::class, 'assessment_id');
    }

    // Relationship ke answers
    public function answers()
    {
        return $this->hasMany(Answer::class, 'assessment_id');
    }

    // Relationship ke questions melalui answers
    public function questions()
    {
        return $this->hasManyThrough(
            Question::class,
            Answer::class,
            'assessment_id', // Foreign key on answers table
            'question_id',   // Foreign key on questions table  
            'assessment_id', // Local key on assessments table
            'question_id'    // Local key on answers table
        );
    }

    // Cek apakah assessment sudah completed
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    // Cek apakah mahasiswa magang
    public function isMagang()
    {
        return $this->status_magang === 'magang';
    }

    // Get semua penilai untuk assessment ini
    public function getPenilaiAttribute()
    {
        return $this->assessmentAssessors->map(function ($aa) {
            return $aa->assessor;
        });
    }

    // Scope untuk assessment yang sedang in_review
    public function scopeInReview($query)
    {
        return $query->where('status', 'in_review');
    }

    // Scope untuk assessment yang completed
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    // Di Assessment.php - tambah methods:

public function parentAssessment()
{
    return $this->belongsTo(Assessment::class, 'parent_assessment_id');
}

public function retryAssessments()
{
    return $this->hasMany(Assessment::class, 'parent_assessment_id');
}

public function isRetry()
{
    return $this->is_retry === 1;
}

public function isRetryPending()
{
    return $this->retry_status === 'pending';
}

public function isRetryApproved()
{
    return $this->retry_status === 'approved';
}

/**
 * Get current semester based on date
 * Format: YYYY-S (2024-1 untuk Ganjil, 2024-2 untuk Genap)
 */
public function getCurrentSemester()
{
    $year = date('Y');
    $month = date('n');
    
    // Semester 1 (Ganjil): Agustus - Januari (8-1)
    // Semester 2 (Genap): Februari - Juli (2-7)
    if ($month >= 8 || $month <= 1) {
        return $year . '-1'; // Ganjil
    } else {
        return $year . '-2'; // Genap
    }
}

/**
 * Atau jika mau lebih simple, pakai method static
 */
public static function getCurrentSemesterStatic()
{
    $year = date('Y');
    $month = date('n');
    
    if ($month >= 8 || $month <= 1) {
        return $year . '-1';
    } else {
        return $year . '-2';
    }
}

public function canRequestRetry()
{
    if (!$this->relationLoaded('user')) {
        $this->load('user');
    }
    
    $basicConditions = [
        'is_mahasiswa' => $this->user->role === 'mahasiswa',
        'completed' => $this->isCompleted(),
        'bukan_retry' => !$this->isRetry(),
        'belum_ada_request' => empty($this->retry_status),
    ];

    // 🎯 CEK LIMIT RETRY PER SEMESTER
    $currentSemester = $this->getCurrentSemester();
    
    $retryCountThisSemester = Assessment::where('user_id', $this->user_id)
        ->where('is_retry', true)
        ->where('retry_semester', $currentSemester)
        ->count();

    $maxRetryPerSemester = 2;
    $retryLimitReached = $retryCountThisSemester >= $maxRetryPerSemester;

    Log::info('Retry Semester Check:', [
        'user_id' => $this->user_id,
        'current_semester' => $currentSemester,
        'retry_count_this_semester' => $retryCountThisSemester,
        'retry_limit_reached' => $retryLimitReached,
        'basic_conditions' => $basicConditions
    ]);

    return $basicConditions['is_mahasiswa'] 
        && $basicConditions['completed']
        && $basicConditions['bukan_retry'] 
        && $basicConditions['belum_ada_request']
        && !$retryLimitReached;
}
// Get incomplete competencies
public function hasIncompleteCompetencies()
{
    $competencyResults = $this->calculateCompetencyLevels();
    return collect($competencyResults)->contains('achieved_level', '<', 3);
}
public function getCompetencyResults()
{
    $this->load(['answers.assessmentAssessor.assessor', 'answers.question']);
    
    $questions = Question::where('is_active', true)->orderBy('question_id')->get();
    
    // Panggil method dari AssessmentResultController
    return (new AssessmentResultController())->calculateCompetencyLevels($this, $questions);
}
public function getAvailableRetrySlots()
{
    if (!$this->relationLoaded('user')) {
        $this->load('user');
    }

    $retrySlots = [
        'magang' => true,
        'tidak_magang' => true
    ];

    // Cek retry yang sudah ada
    $existingRetries = Assessment::where('user_id', $this->user_id)
        ->where('is_retry', true)
        ->get();

    foreach ($existingRetries as $retry) {
        if ($retry->status_magang === 'magang') {
            $retrySlots['magang'] = false;
        } else {
            $retrySlots['tidak_magang'] = false;
        }
    }

    return $retrySlots;
}

// Method untuk cek apakah bisa retry untuk status magang tertentu
public function canRetryForMagangStatus($statusMagang)
{
    $slots = $this->getAvailableRetrySlots();
    
    if ($statusMagang === 'magang') {
        return $slots['magang'];
    } else {
        return $slots['tidak_magang'];
    }
}
}