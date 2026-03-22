<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index()
    {
        return Student::with(['group', 'guardians'])->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'last_name' => 'required',
        ]);

        $student = Student::create([
            ...$request->all(),
            'qr_code' => Str::uuid()
        ]);

        if ($request->has('guardians')) {
            $guardianIds = [];

            foreach ($request->guardians as $g) {
                $guardian = Guardian::create($g);
                $guardianIds[] = $guardian->id;
            }

            $student->guardians()->sync($guardianIds);
        }

        return response()->json($student->load('guardians'), 201);
    }

    public function show($id)
    {
        return Student::with(['group', 'guardians'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return $student;
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}