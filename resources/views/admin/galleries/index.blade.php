@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<div class="d-flex gap-2 mb-3">
    <a class="btn btn-earth" href="{{ route('admin.galleries.create') }}">Tambah galeri</a>

</div>
<div class="panel table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Gambar</th><th>Judul</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($records as $record)
            <tr>
                <td><img class="thumb" src="{{ asset('assets/images/'.$record->image) }}" alt=""></td>
                <td><a href="{{ route('admin.galleries.show', $record) }}">{{ $record->title }}</a></td>
                
                <td><a class="btn btn-outline-dark btn-sm" href="{{ route('admin.galleries.edit', $record) }}">Edit</a>
                    <form class="d-inline" method="post" action="{{ route('admin.galleries.destroy', $record) }}" onsubmit="return confirm('Hapus data ini?')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Hapus</button>
</form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
