<?php

namespace App\Http\Controllers;

use App\Models\ComproUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ComproUserController extends Controller
{
    public function index()
    {
        return ComproUser::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        return ComproUser::create([
            'nama_user' => $request->nama_user,
            'password' => Hash::make($request->password),
        ]);
    }

    public function show($id)
    {
        return ComproUser::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $user = ComproUser::findOrFail($id);

        $user->update([
            'nama_user' => $request->nama_user ?? $user->nama_user,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return $user;
    }

    public function destroy($id)
    {
        return ComproUser::destroy($id);
    }
}
