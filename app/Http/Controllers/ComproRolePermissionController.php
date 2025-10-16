<?php

namespace App\Http\Controllers;

use App\Models\ComproRolePermission;
use Illuminate\Http\Request;

class ComproRolePermissionController extends Controller
{
    public function index()
    {
        return ComproRolePermission::with(['role', 'modul'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_role' => 'required|exists:compro_role,id_role',
            'id_modul' => 'required|exists:compro_modul,id_modul',
        ]);

        return ComproRolePermission::create($request->all());
    }

    public function show($id)
    {
        return ComproRolePermission::with(['role', 'modul'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $permission = ComproRolePermission::findOrFail($id);
        $permission->update($request->all());

        return $permission;
    }

    public function destroy($id)
    {
        return ComproRolePermission::destroy($id);
    }
}
