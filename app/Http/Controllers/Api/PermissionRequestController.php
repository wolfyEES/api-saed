<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermissionRequest;
use Illuminate\Http\Request;

class PermissionRequestController extends Controller
{
    public function index()
    {
        return PermissionRequest::with('student')->get();
    }

    public function store(Request $request)
    {
        return PermissionRequest::create($request->all());
    }

    public function show($id)
    {
        return PermissionRequest::with('student')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $req = PermissionRequest::findOrFail($id);
        $req->update($request->all());

        return $req;
    }

    public function destroy($id)
    {
        PermissionRequest::findOrFail($id)->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}