<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    public function study_plan_detail()
    {
        return $this->belongsTo(Study_plan_detail::class);
    }
}
