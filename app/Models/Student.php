<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_number',
        'name',
        'batch_of',
        'current_semester',
        'total_credits',
        'email',
        'cummulative_gpa',
        'is_active',
        'study_program_id',
        'user_id'
    ];

    protected function casts(): array
    {
        return [
            'batch_of' => 'integer',
            'current_semester' => 'integer',
            'total_credits' => 'integer',
            'cummulative_gpa' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function study_program()
    {
        return $this->belongsTo(Study_program::class);
    }

    public function study_plan()
    {
        return $this->hasMany(Study_plan::class);
    }
}
