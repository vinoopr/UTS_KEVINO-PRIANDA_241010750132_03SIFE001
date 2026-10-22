@extends('layouts.app')

@section('content')
    <p class="text-center text-muted small">Harga merupakan contoh untuk keperluan tugas. Sebagian gambar berupa ilustrasi alat musik.</p>

    <div class="row align-items-center bg-white p-5 shadow-sm">
        <div class="col-md-6 text-center">
            <img src="{{ asset('assets/images/' . $instrument->image) }}" class="img-fluid" alt="{{ $instrument->name }}" style="max-height: 400px;">
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
            <h6 class="text-muted text-uppercase letter-spacing">{{ $instrument->brand }} | {{ $instrument->type }}</h6>
            <h1 class="fw-bold mb-4">{{ $instrument->name }}</h1>
            <h3 class="price-tag mb-4">Rp {{ number_format($instrument->price, 0, ',', '.') }}</h3>
            <p class="lead" style="font-size: 1.1rem; line-height: 1.8;">{{ $instrument->description }}</p>

            <a href="{{ route('instruments.index') }}" class="btn btn-outline-secondary rounded-0 mt-4 px-4 py-2">Kembali ke Daftar</a>
        </div>
    </div>
@endsection
