@extends('admin.layouts.app')

@section('title', 'Criticare')
@section('header', 'Criticare')

@section('content')
    <div class="admin-card">
        <h5 class="mb-4">Daftar Aspirasi Criticare</h5>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($criticares as $criticare)
                    <tr>
                        <td>{{ $criticare->id }}</td>
                        <td>{{ $criticare->nama ?? '-' }}</td>
                        <td>{{ $criticare->email ?? '-' }}</td>
                        <td>{{ Str::limit($criticare->pesan, 50) }}</td>
                        <td>{{ $criticare->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.criticare.show', $criticare) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada aspirasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $criticares->links() }}
    </div>
@endsection
