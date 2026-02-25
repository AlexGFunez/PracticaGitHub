<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\Enrollment;

class Grade extends Model
{
    /** @use HasFactory<\Database\Factories\GradeFactory> */
    use HasFactory;
    protected $fillable = [
        'grade',
    ];

    Public function enrollments()
    {
        return $this->belongsTo(Enrollment::class);
    }
}
