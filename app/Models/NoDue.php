<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoDue extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name', 'enrollment_no', 'department', 'semester',
        'email', 'dues_type', 'amount', 'status', 'remarks',
    ];

    protected $casts = ['amount' => 'decimal:2'];
}
