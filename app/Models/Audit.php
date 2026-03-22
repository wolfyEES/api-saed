<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'method',
        'url',
        'route',
        'user_agent',
        'browser',
        'platform',
        'device',
        'action',
        'module',
        'request_data',
        'response_status',
        'country',
        'city',
        'execution_time'
    ];

    protected $casts = [
        'request_data' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}