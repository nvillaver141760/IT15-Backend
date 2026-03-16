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
        'event_name',
        'attendance_count'
    ];

    protected $casts = [
        'date' => 'date'
    ];
}