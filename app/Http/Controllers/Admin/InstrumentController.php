<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Support\CatalogImages;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InstrumentController extends Controller
{
    public function index()
    {
        return view('admin.instruments.index', ['records' => Instrument::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.instruments.create', ['record' => new Instrument()]);
    }

    public function show(Instrument $instrument)
    {
        return view('admin.instruments.show', ['record' => $instrument]);
    }

    public function edit(Instrument $instrument)
    {
        return view('admin.instruments.edit', ['record' => $instrument]);
    }

    public function store(Request $request)
    {
        $record = new Instrument();
        CatalogImages::save($record, $this->validated($request, false));
        return to_route('admin.instruments.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Instrument $instrument)
    {
        CatalogImages::save($instrument, $this->validated($request, true));
        return to_route('admin.instruments.index')->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(Instrument $instrument)
    {
        CatalogImages::delete($instrument);
        return to_route('admin.instruments.index')->with('status', 'Produk berhasil dihapus.');
    }

    public function report()
    {
        return Pdf::loadView('admin.instruments.report', ['instruments' => Instrument::orderBy('name')->get()])
            ->setPaper('a4')->download('laporan-produk-viznoe-music.pdf');
    }

    private function validated(Request $request, bool $existing): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price' => 'required|integer|min:0|max:2147483647',
            'description' => 'required|string|max:16000',
            'image' => ($existing ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }
}
