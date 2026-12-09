<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\CatalogImages;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return view('admin.articles.index', ['records' => Article::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.articles.create', ['record' => new Article()]);
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', ['record' => $article]);
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', ['record' => $article]);
    }

    public function store(Request $request)
    {
        $record = new Article();
        CatalogImages::save($record, $this->validated($request, false));
        return to_route('admin.articles.index')->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function update(Request $request, Article $article)
    {
        CatalogImages::save($article, $this->validated($request, true));
        return to_route('admin.articles.index')->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(Article $article)
    {
        CatalogImages::delete($article);
        return to_route('admin.articles.index')->with('status', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request, bool $existing): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:16000',
            'image' => ($existing ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }
}
