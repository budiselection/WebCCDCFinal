<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class TracerQuestion extends Model
{
   use HasFactory;

   protected $table      = 'tracer_questions';
    protected $primaryKey = 'question_id';
    public $timestamps = true;

    protected $fillable = [
        'section', 'code', 'question', 'is_required'
    ];

    protected $casts = [
        'is_required' => 'boolean'
    ];

    public function answers()
    {
        return $this->hasMany(TracerQuestionAnswer::class, 'question_id');
    }

    // Helper untuk conditional sections
    public function isConditionalSection()
    {
        return in_array($this->section, ['C1', 'C2', 'C3', 'C4']);
    }
}