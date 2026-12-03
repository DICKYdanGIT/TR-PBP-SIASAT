<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lecturer_detail()
    {
        return $this->hasOne(Lecturer_detail::class);
    }

    public function lecturer_course()
    {
        return $this->hasMany(Lecturer_course::class);
    }
}
