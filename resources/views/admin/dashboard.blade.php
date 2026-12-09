@extends('layouts.admin')
@section('title', 'Dashboard administrator')
@section('content')
<div class="row g-3">
    @foreach ([['instruments', 'Total alat musik', $products], ['articles', 'Total artikel', $articles], ['galleries', 'Total galeri', $galleries], ['profile', 'Status profil perusahaan', $hasProfile ? 'Terisi' : 'Belum diisi']] as [$module, $label, $value])
        <div class="col-md-6">
            <a class="panel d-block text-decoration-none text-dark h-100" href="{{ route('admin.'.$module.'.index') }}">
                {{ $label }}<strong class="metric">{{ $value }}</strong>
            </a>
        </div>
    @endforeach
</div>
@endsection
