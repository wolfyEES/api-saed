<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'phone',
        'qr_code',
        'group_id',
        'status',
        'blood_type',
        'street',
        'external_number',
        'internal_number',
        'neighborhood',
        'city',
        'state',
        'postal_code'
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->last_name;
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function permissionRequests()
    {
        return $this->hasMany(PermissionRequest::class);
    }

    public function guardians()
    {
        return $this->belongsToMany(Guardian::class);
    }
}