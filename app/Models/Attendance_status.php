<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance_status extends Model
{
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
