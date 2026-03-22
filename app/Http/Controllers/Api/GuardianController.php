<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function index()
    {
        return Guardian::with('students')->get();
    }

    public function store(Request $request)
    {
        return Guardian::create($request->all());
    }

    public function show($id)
    {
        return Guardian::with('students')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $guardian = Guardian::findOrFail($id);
        $guardian->update($request->all());

        return $guardian;
    }

    public function destroy($id)
    {
        Guardian::findOrFail($id)->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}