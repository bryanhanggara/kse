@extends('admin.layouts.app')

@section('title', 'Edit Program')
@section('header', 'Edit Program')

@section('content')
    <div class="admin-card">
        <form action="{{ route('admin.program.update', $program) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $program->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="content" class="form-label">Isi Konten</label>
                <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6">{{ old('content', $program->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if($program->photos->isNotEmpty())
            <div class="mb-4">
                <label class="form-label">Foto Saat Ini</label>
                <div class="row g-2">
                    @foreach($program->photos as $photo)
                    <div class="col-auto">
                        <div class="position-relative d-inline-block">
                            <img src="{{ asset('storage/' . $photo->path) }}" alt="" class="rounded" style="height: 80px; width: auto; object-fit: cover;">
                            <label class="position-absolute top-0 end-0 m-1">
                                <input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}"> Hapus
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="mb-4">
                <label for="photos" class="form-label">Tambah Foto Baru (opsional)</label>
                <input type="file" class="form-control @error('photos.*') is-invalid @enderror" id="photos" name="photos[]" multiple accept="image/*">
                <small class="text-muted">Format: jpeg, png, jpg, gif, webp. Maks 5MB per file.</small>
                @error('photos.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.program.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
