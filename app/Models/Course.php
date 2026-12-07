<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_code',
        'course_name',
        'credit_units',
        'status',
        'study_program_id'
    ];

    protected function casts(): array
    {
        return [
            'credit_units' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function lecturer_course()
    {
        return $this->hasMany(Lecturer_course::class);
    }

    public function study_program()
    {
        return $this->belongsTo(Study_program::class);
    }
}
