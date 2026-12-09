@extends('layouts.admin')
@section('title', 'Detail galeri')
@section('content')
<article class="panel form-panel">
    <img class="preview mb-3" src="{{ asset('assets/images/'.$record->image) }}" alt="{{ $record->title }}">
    <h2>{{ $record->title }}</h2>
    <dl>
        <dt>Keterangan</dt><dd class="prose">{{ $record->description }}</dd>
    </dl>
    <a class="btn btn-earth" href="{{ route('admin.galleries.edit', $record) }}">Edit</a>
    <a class="btn btn-link" href="{{ route('admin.galleries.index') }}">Kembali</a>
</article>
@endsection
