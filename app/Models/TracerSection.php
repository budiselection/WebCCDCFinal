<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TracerSection extends Model
{
    use HasFactory;

    protected $primaryKey = 'section_id';
    public $timestamps = true;

    protected $fillable = [
        'name', 'code', 'description', 'order'
    ];

    public function questions()
    {
        return $this->hasMany(TracerQuestion::class, 'section_id')
                    ->orderBy('order');
    }

    public function activeQuestions()
    {
        return $this->questions()->where('is_active', true);
    }
}