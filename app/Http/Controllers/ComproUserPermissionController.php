<?php

namespace App\Http\Controllers;

use App\Models\ComproUserPermission;
use Illuminate\Http\Request;

class ComproUserPermissionController extends Controller
{
    public function index()
    {
        return ComproUserPermission::with(['user', 'role'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:compro_user,id_user',
            'id_role' => 'required|exists:compro_role,id_role',
        ]);

        return ComproUserPermission::create($request->all());
    }

    public function show($id)
    {
        return ComproUserPermission::with(['user', 'role'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $userPermission = ComproUserPermission::findOrFail($id);
        $userPermission->update($request->all());

        return $userPermission;
    }

    public function destroy($id)
    {
        return ComproUserPermission::destroy($id);
    }
}
