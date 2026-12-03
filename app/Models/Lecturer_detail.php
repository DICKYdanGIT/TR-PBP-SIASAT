<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer_detail extends Model
{
    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }
}
