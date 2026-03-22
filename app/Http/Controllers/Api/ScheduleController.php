<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        return Schedule::with(['group', 'teacher', 'subject'])->get();
    }

    public function store(Request $request)
    {
        return Schedule::create($request->all());
    }

    public function show($id)
    {
        return Schedule::with(['group', 'teacher', 'subject'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->all());

        return $schedule;
    }

    public function destroy($id)
    {
        Schedule::findOrFail($id)->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}