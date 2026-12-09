<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Support\CatalogImages;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile.index', ['record' => CompanyProfile::find(1)]);
    }

    public function store(Request $request)
    {
        $record = new CompanyProfile();
        abort_if(CompanyProfile::whereKey(1)->exists(), 409, 'Profil perusahaan sudah tersedia.');
        $record->id = 1;
        CatalogImages::save($record, $this->validated($request, false), 'logo');
        return to_route('admin.profile.index')->with('status', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function update(Request $request)
    {
        CatalogImages::save(CompanyProfile::findOrFail(1), $this->validated($request, true), 'logo');
        return to_route('admin.profile.index')->with('status', 'Perubahan tersimpan.');
    }

    public function destroy()
    {
        CatalogImages::delete(CompanyProfile::findOrFail(1), 'logo');
        return to_route('admin.profile.index')->with('status', 'Profil perusahaan berhasil dihapus.');
    }

    private function validated(Request $request, bool $existing): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'description' => 'required|string|max:16000',
            'vision' => 'required|string|max:16000',
            'mission' => 'required|string|max:16000',
            'address' => 'required|string|max:16000',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'logo' => ($existing ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }
}
