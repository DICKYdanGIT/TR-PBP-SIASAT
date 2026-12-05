<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nim_sequence extends Model
{
    protected $fillable = [
        'study_program_id',
        'batch_of',
        'last_sequence',
    ];

    public function study_program()
    {
        return $this->belongsTo(Study_program::class);
    }
}
