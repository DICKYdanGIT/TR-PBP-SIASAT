<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student_detail extends Model
{
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
