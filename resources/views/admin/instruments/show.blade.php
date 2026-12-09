@extends('layouts.admin')
@section('title', 'Detail produk')
@section('content')
<article class="panel form-panel">
    <img class="preview mb-3" src="{{ asset('assets/images/'.$record->image) }}" alt="{{ $record->name }}">
    <h2>{{ $record->name }}</h2>
    <dl>
        <dt>Merek</dt><dd class="prose">{{ $record->brand }}</dd>
        <dt>Jenis</dt><dd class="prose">{{ $record->type }}</dd>
        <dt>Harga (Rp)</dt><dd class="prose">Rp {{ number_format($record->price, 0, ',', '.') }}</dd>
        <dt>Deskripsi</dt><dd class="prose">{{ $record->description }}</dd>
    </dl>
    <a class="btn btn-earth" href="{{ route('admin.instruments.edit', $record) }}">Edit</a>
    <a class="btn btn-link" href="{{ route('admin.instruments.index') }}">Kembali</a>
</article>
@endsection
