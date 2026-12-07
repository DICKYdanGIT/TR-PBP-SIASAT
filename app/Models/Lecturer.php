<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    protected $fillable = [
        'lecturer_number',
        'name',
        'email',
        'is_active',
        'user_id'
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lecturer_course()
    {
        return $this->hasMany(Lecturer_course::class);
    }
}
