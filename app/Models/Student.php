<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'gender',
        'age',
        'department',
        'course_code',
        'enrollment_date'
    ];

    protected $casts = [
        'enrollment_date' => 'date'
    ];
}