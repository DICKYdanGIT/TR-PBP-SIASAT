<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance_status extends Model
{
    protected $table = 'attendance_status';

    protected $fillable = [
        'name',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
