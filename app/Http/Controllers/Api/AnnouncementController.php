<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        return Announcement::latest()->get();
    }

    public function store(Request $request)
    {
        return Announcement::create([
            ...$request->all(),
            'created_by' => Auth::id()
        ]);
    }

    public function show($id)
    {
        return Announcement::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $a = Announcement::findOrFail($id);
        $a->update($request->all());

        return $a;
    }

    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}