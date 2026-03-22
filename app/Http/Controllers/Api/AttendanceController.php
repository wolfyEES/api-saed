<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $student = Student::where('qr_code', $request->qr)->firstOrFail();

        $today = now()->toDateString();

        $attendance = Attendance::firstOrCreate(
            [
                'student_id' => $student->id,
                'date' => $today
            ],
            [
                'entry_time' => now()->toTimeString()
            ]
        );

        if ($attendance->entry_time && !$attendance->exit_time) {
            $attendance->update([
                'exit_time' => now()->toTimeString()
            ]);
        }

        return response()->json([
            'student' => $student->full_name,
            'status' => 'ok'
        ]);
    }
}