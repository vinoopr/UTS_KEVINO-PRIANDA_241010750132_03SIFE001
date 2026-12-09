@extends('layouts.admin')
@section('title', 'Artikel')
@section('content')
<div class="d-flex gap-2 mb-3">
    <a class="btn btn-earth" href="{{ route('admin.articles.create') }}">Tambah artikel</a>

</div>
<div class="panel table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Gambar</th><th>Judul</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($records as $record)
            <tr>
                <td><img class="thumb" src="{{ asset('assets/images/'.$record->image) }}" alt=""></td>
                <td><a href="{{ route('admin.articles.show', $record) }}">{{ $record->title }}</a></td>
                
                <td><a class="btn btn-outline-dark btn-sm" href="{{ route('admin.articles.edit', $record) }}">Edit</a>
                    <form class="d-inline" method="post" action="{{ route('admin.articles.destroy', $record) }}" onsubmit="return confirm('Hapus data ini?')">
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
