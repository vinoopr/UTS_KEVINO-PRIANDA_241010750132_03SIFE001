@extends('layouts.app')
@section('title', 'Profil Perusahaan - Viznoe Music')

@push('styles')
<style>
    .profile-page { max-width: 56rem; margin: auto; overflow-wrap: anywhere; }
    .profile-page header { background: #e6dfd4; border-bottom: 1px solid #8c7a6b; }
    .profile-page h1, .profile-page h2 { font-family: Baskerville, Georgia, serif; }
    .profile-page .tagline { color: #80513e; }
    .profile-page .copy { white-space: pre-line; line-height: 1.75; }
</style>
@endpush

@section('content')
<main class="profile-page">
    @if ($profile)
        <header class="p-4 p-md-5 d-flex flex-wrap align-items-center gap-4">
            <img width="96" height="96" style="object-fit: contain" src="{{ asset('assets/images/'.$profile->logo) }}" alt="Logo {{ $profile->name }}">
            <div>
                <p class="mb-1">Profil Perusahaan</p>
                <h1>{{ $profile->name }}</h1>
                <p class="tagline fst-italic mb-0">{{ $profile->tagline }}</p>
            </div>
        </header>
        <div class="bg-white p-4 p-md-5">
            <p class="copy lead mb-4">{{ $profile->description }}</p>
            <div class="row g-4">
                <section class="col-md-6"><h2>Visi</h2><p class="copy">{{ $profile->vision }}</p></section>
                <section class="col-md-6"><h2>Misi</h2><p class="copy">{{ $profile->mission }}</p></section>
            </div>
            <section class="border-top pt-4 mt-3">
                <h2>Kontak</h2>
                <address class="mb-0">
                    <span class="copy">{{ $profile->address }}</span><br>
                    {{ $profile->phone }}<br>
                    <a class="link-dark" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                </address>
            </section>
        </div>
    @else
        <h1>Profil Perusahaan</h1>
        <p>Profil Viznoe Music belum tersedia.</p>
    @endif
</main>
@endsection
