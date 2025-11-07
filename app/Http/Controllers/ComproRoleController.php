<?php

namespace App\Http\Controllers;

use App\Models\ComproRole;
use App\Models\ComproModul;
use App\Models\ComproRolePermission;
use Illuminate\Http\Request;

class ComproRoleController extends Controller
{
    // Menampilkan daftar role & modul
    public function index()
    {
        // Ambil semua roles beserta modul terkait
        $roles = ComproRole::with('modules')->get();

        // Tampilkan blade di resources/views/admin/roles/index.blade.php
        return view('admin.roles.index', compact('roles'));
    }

    // Simpan role baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:255',
            'modul_ids' => 'nullable|array',
            'modul_ids.*' => 'exists:compro_modul,id_modul',
        ]);

        // Buat role
        $role = ComproRole::create([
            'nama_role' => $validated['nama_role'],
        ]);

        // Simpan relasi modul (role_permission)
        if (!empty($validated['modul_ids'])) {
            foreach ($validated['modul_ids'] as $id_modul) {
                ComproRolePermission::create([
                    'id_role' => $role->id_role,
                    'id_modul' => $id_modul,
                ]);
            }
        }

        return redirect()->route('admin.roles')->with('success', 'Role berhasil ditambahkan!');
    }

    // Update role
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:255',
            'modul_ids' => 'nullable|array',
            'modul_ids.*' => 'exists:compro_modul,id_modul',
        ]);

        $role = ComproRole::findOrFail($id);
        $role->update([
            'nama_role' => $validated['nama_role'],
        ]);

        // Hapus modul lama, lalu simpan yang baru
        ComproRolePermission::where('id_role', $id)->delete();

        if (!empty($validated['modul_ids'])) {
            foreach ($validated['modul_ids'] as $id_modul) {
                ComproRolePermission::create([
                    'id_role' => $id,
                    'id_modul' => $id_modul,
                ]);
            }
        }

        return redirect()->route('admin.roles')->with('success', 'Role berhasil diperbarui!');
    }

    // Hapus role
    public function destroy($id)
    {
        ComproRolePermission::where('id_role', $id)->delete();
        ComproRole::destroy($id);

        return redirect()->route('admin.roles')->with('success', 'Role berhasil dihapus!');
    }
}
