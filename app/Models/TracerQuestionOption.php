<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TracerQuestionOption extends Model
{
    use HasFactory;

    protected $table = 'tracer_question_options';
    protected $fillable = ['question_id', 'option_text'];

    public function question()
    {
        return $this->belongsTo(TracerQuestion::class, 'question_id');
    }
}