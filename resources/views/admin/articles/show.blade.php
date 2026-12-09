@extends('layouts.admin')
@section('title', 'Detail artikel')
@section('content')
<article class="panel form-panel">
    <img class="preview mb-3" src="{{ asset('assets/images/'.$record->image) }}" alt="{{ $record->title }}">
    <h2>{{ $record->title }}</h2>
    <dl>
        <dt>Isi artikel</dt><dd class="prose">{{ $record->body }}</dd>
    </dl>
    <a class="btn btn-earth" href="{{ route('admin.articles.edit', $record) }}">Edit</a>
    <a class="btn btn-link" href="{{ route('admin.articles.index') }}">Kembali</a>
</article>
@endsection
