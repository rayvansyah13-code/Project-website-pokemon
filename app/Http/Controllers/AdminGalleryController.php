<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminGalleryController extends Controller
{
    /**
     * Menampilkan daftar galeri.
     */
    public function index()
    {
        $galleries = Gallery::latest()->paginate(10);

        return view('admin.galleries.index', compact('galleries'));
    }

    /**
     * Menampilkan form tambah galeri.
     */
    public function create()
    {
        return view('admin.galleries.create');
    }

    /**
     * Menyimpan galeri baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $folder = public_path('images/galleries');

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $imageName = Str::uuid() . '.' . $request->file('image')->extension();

        $request->file('image')->move($folder, $imageName);

        $validated['image'] = $imageName;

        Gallery::create($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail galeri.
     */
    public function show(string $id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.galleries.show', compact('gallery'));
    }

    /**
     * Menampilkan form edit galeri.
     */
    public function edit(string $id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.galleries.edit', compact('gallery'));
    }

    /**
     * Memperbarui galeri.
     */
    public function update(Request $request, string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $folder = public_path('images/galleries');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $imageName = Str::uuid() . '.' . $request->file('image')->extension();

            $request->file('image')->move($folder, $imageName);

            if ($gallery->image && file_exists($folder . '/' . basename($gallery->image))) {
                unlink($folder . '/' . basename($gallery->image));
            }

            $validated['image'] = $imageName;
        }

        $gallery->update($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Menghapus galeri.
     */
    public function destroy(string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $imagePath = public_path(
            'images/galleries/' . basename($gallery->image)
        );

        if ($gallery->image && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}