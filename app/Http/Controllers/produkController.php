<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class produkController extends Controller
{
    public function index(): View
    {
        $products = Produk::latest()->paginate(10);
        return view('admin.produk.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_Produk'      => 'unique:products,kode_Produk|required|string|max:255',
            'nama_Produk'      => 'required|string|max:255',
            'kategori_Produk'  => 'required|in:Makanan,Minuman,Obat,Bahan Dapur',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'gambar'           => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi_Produk' => 'nullable|string'
        ],[
            'kode_Produk.unique'=> 'Kode Produk sudah digunakan!',
            'nama_Produk.required'=> 'Nama Produk wajib diisi!',
            'kategori_Produk.required'=> 'Kategori Produk wajib diisi!',
            'harga.required'=> 'Harga Produk wajib diisi!',
            'stok.required'=> 'Stok Produk wajib diisi!',
            'gambar.required'=> 'Gambar Produk wajib diisi!',
            'nama_Produk.required'=> 'Deskripsi Produk wajib diisi!',

        ]);

        $gambarPath = $request->file('gambar')->store('public/products');

        Produk::create([
            'kode_Produk'      => $request->kode_Produk,
            'nama_Produk'      => $request->nama_Produk,
            'kategori_Produk'  => $request->kategori_Produk,
            'harga'            => $request->harga,
            'stok'             => $request->stok,
            'gambar'           => basename($gambarPath),
            'deskripsi_Produk' => $request->deskripsi_Produk
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(string $id): View
    {
        $product = Produk::findOrFail($id);
        return view('admin.produk.show', compact('product'));
    }

    public function edit(string $id): View
    {
        $product = Produk::findOrFail($id);
        return view('admin.produk.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Produk::findOrFail($id);

        $request->validate([
            'nama_Produk'      => 'required',
            'kategori_Produk'  => 'required|in:Makanan,Minuman,Obat,Bahan Dapur',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi_Produk' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && Storage::exists('public/products/' . $product->gambar)) {
                Storage::delete('public/products/' . $product->gambar);
            }

            $path = $request->file('gambar')->store('public/products');
            $product->gambar = basename($path);
        }

        $product->update([
            'nama_Produk'      => $request->nama_Produk,
            'kategori_Produk'  => $request->kategori_Produk,
            'harga'            => $request->harga,
            'stok'             => $request->stok,
            'deskripsi_Produk' => $request->deskripsi_Produk,
            'gambar'           => $product->gambar,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id): RedirectResponse
    {
        $product = Produk::findOrFail($id);
        if ($product->gambar && Storage::exists('public/products/' . $product->gambar)) {
            Storage::delete('public/products/' . $product->gambar);
        }

        $product->delete();

        return redirect()->route('produks.index')->with(['success' => 'Data berhasil dihapus!']);
    }
}
