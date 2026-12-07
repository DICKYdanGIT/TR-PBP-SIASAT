<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study_plan extends Model
{
    protected $fillable = [
        'status',
        'student_id',
        'semester_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function study_plan_detail()
    {
        return $this->hasMany(Study_plan_detail::class);
    }

}
