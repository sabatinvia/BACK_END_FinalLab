<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'type',
        'label',
        'students_present',
        'students_absent',
        'total_students',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}