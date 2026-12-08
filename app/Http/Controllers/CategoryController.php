<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller
{
     // Menampilkan seluruh data kategori
    public function index()
    {
        $categories = Category::all();

        return view(
            'categories.categories',
            compact('categories')
        );
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('categories.categories-entry');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:60|unique:categories,nama',
            'ikon' => 'nullable|string|max:20',
            'deskripsi' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif'
        ]);

        Category::create([
            'nama' => $request->nama,
            'ikon' => $request->ikon ?: '🏅',
            'deskripsi' => $request->deskripsi,
            'status' => $request->status
        ]);

        return redirect('/category')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view(
            'categories.categories-edit',
            compact('category')
        );
    }

    // Memperbarui data kategori
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:60',
                Rule::unique('categories', 'nama')
                    ->ignore($category->id, 'id')
            ],
            'ikon' => 'nullable|string|max:20',
            'deskripsi' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif'
        ]);

        $category->update([
            'nama' => $request->nama,
            'ikon' => $request->ikon ?: '🏅',
            'deskripsi' => $request->deskripsi,
            'status' => $request->status
        ]);

        return redirect('/category')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menampilkan konfirmasi hapus
    public function delete($id)
    {
        $category = Category::findOrFail($id);

        return view(
            'categories.categories-hapus',
            compact('category')
        );
    }

    // Menghapus kategori
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect('/category')
            ->with('success', 'Kategori berhasil dihapus.');
}
}
