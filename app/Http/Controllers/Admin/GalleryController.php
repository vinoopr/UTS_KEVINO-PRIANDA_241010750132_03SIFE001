<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\CatalogImages;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.galleries.index', ['records' => Gallery::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.galleries.create', ['record' => new Gallery()]);
    }

    public function show(Gallery $gallery)
    {
        return view('admin.galleries.show', ['record' => $gallery]);
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', ['record' => $gallery]);
    }

    public function store(Request $request)
    {
        $record = new Gallery();
        CatalogImages::save($record, $this->validated($request, false));
        return to_route('admin.galleries.index')->with('status', 'Galeri berhasil ditambahkan.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        CatalogImages::save($gallery, $this->validated($request, true));
        return to_route('admin.galleries.index')->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(Gallery $gallery)
    {
        CatalogImages::delete($gallery);
        return to_route('admin.galleries.index')->with('status', 'Galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $existing): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:16000',
            'image' => ($existing ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }
}
