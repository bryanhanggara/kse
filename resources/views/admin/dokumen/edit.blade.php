@extends('admin.layouts.app')

@section('title', 'Edit Dokumen')
@section('header', 'Edit Dokumen')

@section('content')
    <div class="admin-card">
        <form action="{{ route('admin.dokumen.update', $document) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $document->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="file" class="form-label">File PDF</label>
                <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah file. Format: PDF. Maks 10MB.</small>
                @if($document->file_path)
                <p class="mt-2 mb-0 small text-muted">
                    File saat ini: <a href="{{ $document->url }}" target="_blank">Buka PDF</a>
                </p>
                @endif
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.dokumen.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
