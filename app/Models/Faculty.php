<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    public function study_program()
    {
        return $this->hasMany(Study_program::class);
    }
}
