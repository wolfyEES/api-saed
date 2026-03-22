<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        return Group::with('students')->get();
    }

    public function store(Request $request)
    {
        return Group::create($request->all());
    }

    public function show($id)
    {
        return Group::with('students')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $group = Group::findOrFail($id);
        $group->update($request->all());

        return $group;
    }

    public function destroy($id)
    {
        Group::findOrFail($id)->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}