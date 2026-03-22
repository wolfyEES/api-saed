<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermissionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'reason',
        'date',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}