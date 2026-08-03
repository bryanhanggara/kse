@extends('admin.layouts.app')

@section('title', 'Dokumen')
@section('header', 'Dokumen')

@section('content')
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Daftar Dokumen</h5>
            <a href="{{ route('admin.dokumen.create') }}" class="btn btn-primary">Tambah Dokumen</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td>{{ $document->id }}</td>
                        <td>{{ $document->title }}</td>
                        <td>{{ $document->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ $document->url }}" target="_blank" class="btn btn-sm btn-outline-secondary">Buka PDF</a>
                            <a href="{{ route('admin.dokumen.edit', $document) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.dokumen.destroy', $document) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada dokumen.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $documents->links() }}
    </div>
@endsection
