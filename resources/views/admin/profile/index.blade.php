@extends('layouts.admin')
@section('title', 'Profil perusahaan')
@section('content')
@if ($record)
    <div class="mb-3 d-flex justify-content-between"><h2>{{ $record->name }}</h2><form class="d-inline" method="post" action="{{ route('admin.profile.destroy') }}" onsubmit="return confirm('Hapus data ini?')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Hapus</button>
</form></div>
@else
    <p>Isi profil untuk menampilkannya di beranda.</p>
@endif
@include('admin.profile._form', ['record' => $record ?? new \App\Models\CompanyProfile()])
@endsection
