<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BizPulse extends Model
{
    protected $table = 'biz_pulses';

    protected $fillable = ['week_of', 'revenue', 'costs', 'decision'];

    protected $casts = ['week_of' => 'date', 'revenue' => 'decimal:2', 'costs' => 'decimal:2'];
}
