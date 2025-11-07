<?php

namespace App\Http\Controllers;

use App\Models\ComproUser;
use App\Models\ComproRole;
use App\Models\ComproUserPermission;
use Illuminate\Http\Request;

class ComproUserPermissionController extends Controller
{
    /**
     * Menampilkan daftar user untuk dipilih siapa yang mau diatur.
     */
    public function index()
    {
        $users = ComproUser::all();

        // View hanya menampilkan daftar user
        return view('admin.permissions.index', [
            'users' => $users,
            'user' => null,
            'roles' => [],
            'userRoles' => [],
        ]);
    }

    /**
     * Menampilkan halaman edit permission user (pilih role).
     */
    public function edit($id)
    {
        $users = ComproUser::all(); // supaya sidebar user tetap muncul
        $user = ComproUser::with('permissions')->findOrFail($id);
        $roles = ComproRole::with(['modules'])->get();

        // Ambil daftar id_role yang sudah dimiliki user
        $userRoles = $user->permissions->pluck('id_role')->toArray();

        return view('admin.permissions.index', compact('users', 'user', 'roles', 'userRoles'));
    }

    /**
     * Update role yang dimiliki user.
     */
    public function update(Request $request, $id)
    {
        $user = ComproUser::findOrFail($id);

        // Hapus semua permission lama user
        ComproUserPermission::where('id_user', $user->id_user)->delete();

        // Simpan role baru yang dipilih
        if ($request->has('roles')) {
            foreach ($request->roles as $roleId) {
                ComproUserPermission::create([
                    'id_user' => $user->id_user,
                    'id_role' => $roleId,
                ]);
            }
        }

        return redirect()->route('admin.permissions')
            ->with('success', 'User permissions updated successfully!');
    }
}
