<form class="panel form-panel" method="post" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.galleries.update', $record) : route('admin.galleries.store') }}">
    @csrf
    @if ($record->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="title">Judul</label>
        <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" type="text" value="{{ old('title', $record->title) }}" maxlength="255" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Keterangan</label>
        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $record->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
    <a class="btn btn-link" href="{{ route('admin.galleries.index') }}">Batal</a>
</form>
