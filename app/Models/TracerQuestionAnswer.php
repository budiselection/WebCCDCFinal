<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TracerQuestionAnswer extends Model
{
    use HasFactory;

    protected $table      = 'tracer_question_answers';
    protected $primaryKey = 'answer_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id', 'section', 'question_id', 'answer_text'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function question()
    {
        return $this->belongsTo(TracerQuestion::class, 'question_id');
    }
}