@extends('layouts.app')

@push('styles')
<style>
.music-showcase { padding: clamp(25px, 5vw, 65px) 16px 45px; }
.showcase-intro { max-width: 740px; margin: auto; text-align: center; }
.showcase-emblem { color: #916448; font-size: 34px; }
.showcase-eyebrow { margin: 12px 0 30px; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; color: #7a6c5d; }
.showcase-welcome { margin-bottom: 15px; font: italic 28px/1.4 'Baskerville', 'Palatino Linotype', 'Book Antiqua', Georgia, serif; color: #7a6c5d; }
.showcase-title { margin: 0 0 24px; font: 400 clamp(44px, 7vw, 88px)/1.1 'Baskerville', 'Palatino Linotype', 'Book Antiqua', Georgia, serif; letter-spacing: -1.5px; }
.showcase-title span { display: block; color: #916448; font-style: italic; }
.showcase-description { max-width: 420px; margin: 0 auto 30px; color: #776c60; font-size: 15px; line-height: 1.8; }
.showcase-identity { margin: 30px auto; font-size: 14px; line-height: 1.9; overflow-wrap: anywhere; }
.showcase-identity p { margin: 0; }
.company-section { border-top: 1px solid #8c7a6b; padding: 2.5rem 0; }
.company-section h2 { font: 2.3rem Baskerville, Georgia, serif; margin-bottom: 1.5rem; }
.company-section img { width: 100%; aspect-ratio: 4/3; object-fit: cover; }
.company-section .company-logo { width: 6rem; height: 6rem; object-fit: contain; }
.company-copy { white-space: pre-line; overflow-wrap: anywhere; }
.showcase-identity a { color: inherit; text-decoration: none; }
.showcase-identity a:hover { text-decoration: underline; }
.showcase-identity strong { display: block; margin-top: 10px; font: 400 25px/1.4 'Baskerville', 'Palatino Linotype', 'Book Antiqua', Georgia, serif; letter-spacing: 1px; }
</style>
@endpush

@section('content')
<section class="music-showcase" aria-labelledby="showcase-title">
    <div class="showcase-intro">
        <div class="showcase-emblem" aria-hidden="true">♫</div>
        <p class="showcase-eyebrow">Viznoe Music · Instrument Store</p>
        <p class="showcase-welcome">Selamat datang di</p>
        <h1 class="showcase-title" id="showcase-title">Rumah untuk<span>Setiap Nada.</span></h1>
        <p class="showcase-description">Dari petikan pertama hingga panggung impian. Temukan gitar, keyboard, dan drum pilihan untuk musikmu.</p>
        <div class="showcase-identity" aria-label="Identitas mahasiswa">
            <p>NIM: 241011750132</p>
            <p><a href="mailto:kevinoprianda10@gmail.com">kevinoprianda10@gmail.com</a></p>
            <p>Prodi Sistem Informasi</p>
            <strong>Kevino Prianda</strong>
        </div>
        <a href="{{ route('instruments.index') }}" class="btn btn-earth text-uppercase rounded-0">Jelajahi Katalog &rarr;</a>
    </div>
</section>
@if ($profile)
<section class="company-section">
    <div class="d-flex align-items-center gap-3 mb-3">
        <img class="company-logo" src="{{ asset('assets/images/'.$profile->logo) }}" alt="Logo {{ $profile->name }}">
        <div><h2 class="mb-1">{{ $profile->name }}</h2><p class="mb-0">{{ $profile->tagline }}</p></div>
    </div>
    <p class="company-copy">{{ $profile->description }}</p>
    <div class="row g-4">
        <div class="col-md-4"><h3 class="h5">Visi</h3><p class="company-copy">{{ $profile->vision }}</p></div>
        <div class="col-md-4"><h3 class="h5">Misi</h3><p class="company-copy">{{ $profile->mission }}</p></div>
        <div class="col-md-4"><h3 class="h5">Kontak</h3>
            <address><span class="company-copy">{{ $profile->address }}</span><br>{{ $profile->phone }}<br>
                <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
            </address>
        </div>
    </div>
</section>
@endif
@if ($articles->isNotEmpty())
<section class="company-section">
    <h2>Artikel &amp; Berita</h2>
    <div class="row g-4">
        @foreach ($articles as $article)
            <article class="col-md-6">
                <div class="bg-white h-100">
                    <img loading="lazy" src="{{ asset('assets/images/'.$article->image) }}" alt="{{ $article->title }}">
                    <div class="p-4">
                        <h3 class="h4">{{ $article->title }}</h3>
                        <details><summary>Baca artikel</summary><p class="company-copy mt-2">{{ $article->body }}</p></details>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
@if ($galleries->isNotEmpty())
<section class="company-section">
    <h2>Galeri</h2>
    <div class="row g-4">
        @foreach ($galleries as $item)
            <figure class="col-sm-6 col-lg-4">
                <img loading="lazy" src="{{ asset('assets/images/'.$item->image) }}" alt="{{ $item->title }}">
                <figcaption class="mt-2"><strong>{{ $item->title }}</strong><p class="company-copy">{{ $item->description }}</p></figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif
@endsection
