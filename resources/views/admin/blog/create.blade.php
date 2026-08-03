@extends('admin.layouts.app')

@section('title', 'Tambah Blog')
@section('header', 'Tambah Blog')

@section('content')
    <div class="admin-card">
        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="content" class="form-label">Isi Konten</label>
                <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6">{{ old('content') }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="activity_date" class="form-label">Tanggal Kegiatan <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('activity_date') is-invalid @enderror" id="activity_date" name="activity_date" value="{{ old('activity_date') }}" required>
                @error('activity_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label class="form-label">Foto (bisa lebih dari 1)</label>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <label for="photos" class="btn btn-outline-primary mb-0">📷 Tambah Foto</label>
                    <input type="file" class="d-none @error('photos.*') is-invalid @enderror" id="photos" name="photos[]" multiple accept="image/*">
                    <span class="text-muted small" id="photo-filename"></span>
                </div>
                <small class="text-muted d-block mt-1">Format: jpeg, png, jpg, gif, webp. Maks 5MB per file.</small>
                @error('photos.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('photos').addEventListener('change', function() {
            document.getElementById('photo-filename').textContent = this.files.length ? this.files.length + ' file dipilih' : '';
        });
    </script>
@endsection
