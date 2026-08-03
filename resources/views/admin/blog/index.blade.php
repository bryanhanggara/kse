@extends('admin.layouts.app')

@section('title', 'Blog')
@section('header', 'Blog')

@section('content')
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Daftar Blog</h5>
            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">Tambah Blog</a>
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
                        <th>Tanggal Kegiatan</th>
                        <th>Foto</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                    <tr>
                        <td>{{ $blog->id }}</td>
                        <td>{{ Str::limit($blog->title, 50) }}</td>
                        <td>{{ optional($blog->activity_date)->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $blog->photos_count }} foto</td>
                        <td>{{ $blog->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('blog.show', $blog) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            <a href="{{ route('admin.blog.edit', $blog) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.blog.destroy', $blog) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus blog ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada blog.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $blogs->links() }}
    </div>
@endsection
