@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="d-flex gap-2 mb-3">
    <a class="btn btn-earth" href="{{ route('admin.instruments.create') }}">Tambah produk</a>
    <a class="btn btn-outline-dark" href="{{ route('admin.instruments.report') }}">Unduh laporan PDF</a>
</div>
<div class="panel table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Gambar</th><th>Nama produk</th><th>Harga</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($records as $record)
            <tr>
                <td><img class="thumb" src="{{ asset('assets/images/'.$record->image) }}" alt=""></td>
                <td><a href="{{ route('admin.instruments.show', $record) }}">{{ $record->name }}</a></td>
                <td>Rp {{ number_format($record->price, 0, ',', '.') }}</td>
                <td><a class="btn btn-outline-dark btn-sm" href="{{ route('admin.instruments.edit', $record) }}">Edit</a>
                    <form class="d-inline" method="post" action="{{ route('admin.instruments.destroy', $record) }}" onsubmit="return confirm('Hapus data ini?')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Hapus</button>
</form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
