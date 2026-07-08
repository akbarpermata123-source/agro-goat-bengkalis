<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. READ: Menampilkan semua data kambing
    public function index()
    {
        $goats = Product::all();
        return view('admin.products.index', compact('goats'));
    }

    // 2. CREATE: Menampilkan halaman form tambah kambing
    public function create()
    {
        return view('admin.products.create');
    }

    // 3. CREATE (Proses): Menyimpan data kambing baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required',
            'weight' => 'required|numeric',
            'age' => 'required|integer',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'required',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products.index')->with('success', 'Data kambing berhasil ditambahkan!');
    }

    // 4. UPDATE: Menampilkan halaman form edit data kambing
    public function edit($id)
    {
        $goat = Product::findOrFail($id);
        return view('admin.products.edit', compact('goat'));
    }

    // 5. UPDATE (Proses): Memperbarui data di database
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required',
            'weight' => 'required|numeric',
            'age' => 'required|integer',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'required',
        ]);

        $goat = Product::findOrFail($id);
        $goat->update($request->all());

        return redirect()->route('admin.products.index')->with('success', 'Data kambing berhasil diubah!');
    }

    // 6. DELETE: Menghapus data kambing dari database
    public function destroy($id)
    {
        $goat = Product::findOrFail($id);
        $goat->delete();

        return redirect()->route('admin.products.index')->with('success', 'Data kambing berhasil dihapus!');
    }
}