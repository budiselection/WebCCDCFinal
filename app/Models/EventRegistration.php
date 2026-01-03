<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventRegistration extends Model
{
    use HasFactory;

    protected $table = 'event_registrations';
    protected $primaryKey = 'reg_id';

    protected $fillable = [
        'user_id','event_id','status','certificate_path'
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function event()
    {
        return $this->belongsTo(MiniBootcampEvent::class, 'event_id', 'event_id');
    }
}