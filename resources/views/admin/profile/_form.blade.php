<form class="panel form-panel" method="post" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.profile.update') : route('admin.profile.store') }}">
    @csrf
    @if ($record->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="name">Nama perusahaan</label>
        <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" type="text" value="{{ old('name', $record->name) }}" maxlength="255" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="tagline">Tagline</label>
        <input id="tagline" name="tagline" class="form-control @error('tagline') is-invalid @enderror" type="text" value="{{ old('tagline', $record->tagline) }}" maxlength="255" required>
        @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Deskripsi</label>
        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $record->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="vision">Visi</label>
        <textarea id="vision" name="vision" class="form-control @error('vision') is-invalid @enderror" rows="4" required>{{ old('vision', $record->vision) }}</textarea>
        @error('vision') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="mission">Misi</label>
        <textarea id="mission" name="mission" class="form-control @error('mission') is-invalid @enderror" rows="4" required>{{ old('mission', $record->mission) }}</textarea>
        @error('mission') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="address">Alamat</label>
        <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="4" required>{{ old('address', $record->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="phone">Telepon</label>
        <input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" type="tel" value="{{ old('phone', $record->phone) }}" maxlength="255" required>
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input id="email" name="email" class="form-control @error('email') is-invalid @enderror" type="email" value="{{ old('email', $record->email) }}" maxlength="255" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="logo">Logo</label>
        @if ($record->logo)
            <img class="thumb d-block mb-2" src="{{ asset('assets/images/'.$record->logo) }}" alt="Logo saat ini">
        @endif
        <input id="logo" name="logo" class="form-control @error('logo') is-invalid @enderror" type="file" accept="image/jpeg,image/png,image/webp" @required(! $record->exists)>
        <small>JPG, PNG, atau WebP, maksimal 4 MB.@if ($record->exists) Kosongkan untuk memakai gambar saat ini.@endif</small>
        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-earth">Simpan</button>

</form>
