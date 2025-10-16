<?php

namespace App\Http\Controllers;

use App\Models\ComproRole;
use Illuminate\Http\Request;

class ComproRoleController extends Controller
{
    public function index()
    {
        return ComproRole::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:255',
        ]);

        return ComproRole::create($request->all());
    }

    public function show($id)
    {
        return ComproRole::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $role = ComproRole::findOrFail($id);
        $role->update($request->all());

        return $role;
    }

    public function destroy($id)
    {
        return ComproRole::destroy($id);
    }
}
