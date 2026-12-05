<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'faculty_name',
    ];

    public function study_program()
    {
        return $this->hasMany(Study_program::class);
    }
}
