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
            <p><a href="mailto:kevino.prianda10@gmail.com">kevino.prianda10@gmail.com</a></p>
            <p>Prodi Sistem Informasi</p>
            <strong>Kevino Prianda</strong>
        </div>
        <a href="{{ route('instruments.index') }}" class="btn btn-earth text-uppercase rounded-0">Jelajahi Katalog &rarr;</a>
    </div>
</section>
@endsection
