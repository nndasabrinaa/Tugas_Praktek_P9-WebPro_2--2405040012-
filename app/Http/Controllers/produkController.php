<?php

namespace App\Http\Controllers;

use App\Models\Produk; 
use App\Models\Kategori; 
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all(); 

        return view('produk.index', compact('produk'));
    }

    public function create()
    { 
        $kategori = Kategori::all(); 

        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $aturan = [
            'nama'     => ['required'],
            'kategori' => ['required'],
            'qty'      => ['required', 'numeric'],
            'beli'     => ['required', 'numeric'],
            'jual'     => ['required', 'numeric'],
        ];
 
        $pesan = [
            'required' => 'Data ini Wajib Diisi!',
            'numeric'  => 'Mohon isi dengan angka.',
        ];

        $validatedData = $request->validate($aturan, $pesan);

        Produk::create([
            'nama'        => $validatedData['nama'],      
            'id_kategori' => $validatedData['kategori'],  
            'qty'         => $validatedData['qty'],       
            'harga_beli'  => $validatedData['beli'],      
            'harga_jual'  => $validatedData['jual'],      
        ]);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil ditambahkan!');
    }
}