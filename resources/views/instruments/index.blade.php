@extends('layouts.app')

@section('content')
    <div class="text-center mb-5">
        <h2 class="fw-light mb-3">Temukan Suara Terbaikmu</h2>
        <p class="text-muted">Koleksi instrumen pilihan dari Viznoe Music untuk menemani perjalanan musikmu.</p>
    </div>

    <p class="text-center text-muted small">Harga merupakan contoh untuk keperluan tugas. Sebagian gambar berupa ilustrasi alat musik.</p>

    <div class="row g-4">
        @foreach($instruments as $item)
        <div class="col-md-4 col-sm-6">
            <div class="card card-custom h-100 rounded-0">
                <!-- Gambar Produk -->
                <div class="text-center p-4 bg-white">
                    <img src="{{ asset('assets/images/' . $item->image) }}" class="img-fluid" alt="{{ $item->name }}" style="height: 220px; object-fit: contain;">
                </div>

                <div class="card-body d-flex flex-column text-center">
                    <span class="text-muted small text-uppercase mb-2" style="letter-spacing: 1px;">{{ $item->brand }}</span>
                    <h5 class="card-title fw-bold mb-3">{{ $item->name }}</h5>

                    <!-- Harga Produk -->
                    <p class="price-text mt-auto mb-4">Rp {{ number_format($item->price, 0, ',', '.') }}</p>

                    <!-- Tombol Navigasi ke Detail -->
                    <a href="{{ route('instruments.show', $item->id) }}" class="btn btn-earth text-uppercase rounded-0 w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection
