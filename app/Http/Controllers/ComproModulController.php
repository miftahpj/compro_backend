<?php

namespace App\Http\Controllers;

use App\Models\ComproModul;
use Illuminate\Http\Request;

class ComproModulController extends Controller
{
    public function index()
    {
        return ComproModul::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_modul' => 'required|string|max:255',
        ]);

        return ComproModul::create($request->all());
    }

    public function show($id)
    {
        return ComproModul::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $modul = ComproModul::findOrFail($id);
        $modul->update($request->all());

        return $modul;
    }

    public function destroy($id)
    {
        return ComproModul::destroy($id);
    }
}
