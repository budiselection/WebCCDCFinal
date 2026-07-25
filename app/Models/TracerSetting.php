<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TracerSetting extends Model
{
    protected $table = 'tracer_settings';
    
    /**
     * Kolom yang dapat diisi (mass assignment)
     */
    protected $fillable = [
        'open_at',
        'close_at',
        'is_open'
    ];
    
    /**
     * Kolom yang harus diperlakukan sebagai tanggal
     */
    protected $dates = [
        'open_at',
        'close_at',
        'created_at',
        'updated_at'
    ];
    
    /**
     * Kolom yang harus di-cast ke tipe data tertentu
     */
    protected $casts = [
        'is_open' => 'boolean'
    ];
}