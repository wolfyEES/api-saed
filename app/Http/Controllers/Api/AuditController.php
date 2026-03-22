<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        return Audit::when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->ip, fn($q) => $q->where('ip_address', $request->ip))
            ->latest()
            ->paginate(20);
    }
}