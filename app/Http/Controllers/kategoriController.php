<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class kategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        Kategori::create(['nama' => $request->nama]);
        return redirect()->route('kategori.index');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        // 1. Cari datanya berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // 2. Update datanya
        $kategori->update([
            'nama' => $request->nama
        ]);

        // 3. Kembalikan ke halaman index
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diubah');
    }    

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return redirect()->route('kategori.index');
    }
}