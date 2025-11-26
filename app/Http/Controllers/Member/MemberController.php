<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Toko;
use App\Models\Produk;

class MemberController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $toko = Toko::where('id_user', $userId)->first();
        $produk = $toko ? Produk::where('id_toko', $toko->id)->get() : collect();

        return view('member.dashboard', compact('toko', 'produk'));
    }
    public function store(Request $request)
{
    $request->validate([
        'nama_produk' => 'required',
        'id_kategori' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'deskripsi' => 'required',
        'gambar' => 'nullable|image|max:2048',
    ]);

    $toko = Toko::where('id_user', Auth::id())->firstOrFail();

    $gambar = $request->hasFile('gambar')
        ? $request->file('gambar')->store('produk', 'public')
        : null;

    Produk::create([
        'id_toko' => $toko->id,             // FIX
        'id_kategori' => $request->id_kategori,
        'nama_produk' => $request->nama_produk,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'deskripsi' => $request->deskripsi,
        'gambar' => $gambar,
    ]);

    return redirect()->route('member.dashboard')->with('success', 'Produk berhasil ditambahkan!');
}

}
