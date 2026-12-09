<form class="panel form-panel" method="post" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.instruments.update', $record) : route('admin.instruments.store') }}">
    @csrf
    @if ($record->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="name">Nama produk</label>
        <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" type="text" value="{{ old('name', $record->name) }}" maxlength="255" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="brand">Merek</label>
        <input id="brand" name="brand" class="form-control @error('brand') is-invalid @enderror" type="text" value="{{ old('brand', $record->brand) }}" maxlength="255" required>
        @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="type">Jenis</label>
        <input id="type" name="type" class="form-control @error('type') is-invalid @enderror" type="text" value="{{ old('type', $record->type) }}" maxlength="255" required>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="price">Harga (Rp)</label>
        <input id="price" name="price" class="form-control @error('price') is-invalid @enderror" type="number" value="{{ old('price', $record->price) }}" min="0" max="2147483647" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Deskripsi</label>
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
    <a class="btn btn-link" href="{{ route('admin.instruments.index') }}">Batal</a>
</form>
