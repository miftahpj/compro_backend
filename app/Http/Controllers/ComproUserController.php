<?php

namespace App\Http\Controllers;

use App\Models\ComproUser;
use Illuminate\Http\Request;

class ComproUserController extends Controller
{
    public function index()
    {
        $users = ComproUser::all();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        ComproUser::create([
            'nama_user' => $request->nama_user,
            'password' => $request->password, // tanpa hash
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = ComproUser::findOrFail($id);

        $user->update([
            'nama_user' => $request->nama_user ?? $user->nama_user,
            'password' => $request->password ?? $user->password, // tanpa hash
        ]);

        return redirect()->back()->with('success', 'User berhasil diperbarui!');
    }

    public function destroy($id)
    {
        ComproUser::destroy($id);
        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }
}
