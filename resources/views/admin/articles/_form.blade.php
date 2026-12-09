<form class="panel form-panel" method="post" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.articles.update', $record) : route('admin.articles.store') }}">
    @csrf
    @if ($record->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="title">Judul</label>
        <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" type="text" value="{{ old('title', $record->title) }}" maxlength="255" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="body">Isi artikel</label>
        <textarea id="body" name="body" class="form-control @error('body') is-invalid @enderror" rows="4" required>{{ old('body', $record->body) }}</textarea>
        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="image">Gambar</label>
        @if ($record->image)
            <img class="thumb d-block mb-2" src="{{ asset('assets/images/'.$record->image) }}" alt="Gambar saat ini">
        @endif
        <input id="image" name="image" class="form-control @error('image') is-invalid @enderror" type="file" accept="image/jpeg,image/png,image/webp" @required(! $record->exists)>
        <small>JPG, PNG, atau WebP, maksimal 4 MB.@if ($record->exists) Kosongkan untuk memakai gambar saat ini.@endif</small>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-earth">Simpan</button>
    <a class="btn btn-link" href="{{ route('admin.articles.index') }}">Batal</a>
</form>
