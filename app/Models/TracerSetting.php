<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TracerSetting extends Model
{
    protected $table = 'tracer_settings';
    protected $dates = ['open_at','close_at'];
}