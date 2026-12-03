<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    public function study_plan()
    {
        return $this->hasMany(Study_plan::class);
    }
}
