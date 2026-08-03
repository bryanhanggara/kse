@extends('admin.layouts.app')

@section('title', 'Program')
@section('header', 'Program')

@section('content')
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Daftar Program</h5>
            <a href="{{ route('admin.program.create') }}" class="btn btn-primary">Tambah Program</a>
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
                        <th>Foto</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programs as $program)
                    <tr>
                        <td>{{ $program->id }}</td>
                        <td>{{ Str::limit($program->title, 50) }}</td>
                        <td>{{ $program->photos_count }} foto</td>
                        <td>{{ $program->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('programs.show', $program) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            <a href="{{ route('admin.program.edit', $program) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.program.destroy', $program) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus program ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada program.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $programs->links() }}
    </div>
@endsection
