<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Menampilkan data
    public function index()
    {
        $categories = Categories::all();
        return view('admin.category.index', compact('categories'));
    }

    // Menambah data kategori
    public function store(Request $request)
    {
        // dd($request->all());

        // Validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' => 'required|string|max:225'
        ], [
            'name.required' => 'Nama kategori perlu diisi terlebih dahulu.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Maksimal dari nama kategori adalah 255 karakter.',
        ]);

        // Proses menyimpan dalam database
        Categories::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');  //data session = sementara dan nggak disimpan dalam database
    }

    // Update data
    public function update(Request $request, $id)
    {
        // Validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' => 'required|string|max:225'
        ], [
            'name.required' => 'Nama kategori perlu diisi terlebih dahulu.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Maksimal dari nama kategori adalah 255 karakter.',
        ]);

        // Pengecekan id, apakah datanya ada atau tidak
        $categori = Categories::findOrFail($id);

        // Perubahan dalam database
        $categori->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil diubah');
    }

    // Hapus kategori
    public function destroy($id)
    {
        // Cek Data
        $category = Categories::findOrFail($id);
        // Menghapus data
        $category->delete();
        
        return back()->with('success', 'Kategori berhasil dihapus');
    }
}
