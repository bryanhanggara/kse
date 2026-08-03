@extends('admin.layouts.app')

@section('title', 'Detail Criticare')
@section('header', 'Detail Aspirasi')

@section('content')
    <div class="admin-card">
        <a href="{{ route('admin.criticare.index') }}" class="btn btn-outline-secondary btn-sm mb-3">← Kembali</a>

        <dl class="row">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $criticare->nama ?? '(Anonim)' }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $criticare->email ?? '-' }}</dd>

            <dt class="col-sm-3">Angkatan</dt>
            <dd class="col-sm-9">{{ $criticare->angkatan ?? '-' }}</dd>

            <dt class="col-sm-3">Fakultas</dt>
            <dd class="col-sm-9">{{ $criticare->fakultas ?? '-' }}</dd>

            <dt class="col-sm-3">Jurusan</dt>
            <dd class="col-sm-9">{{ $criticare->jurusan ?? '-' }}</dd>

            <dt class="col-sm-3">Gen</dt>
            <dd class="col-sm-9">{{ $criticare->gen ?? '-' }}</dd>

            <dt class="col-sm-3">Pesan</dt>
            <dd class="col-sm-9">{{ $criticare->pesan }}</dd>

            <dt class="col-sm-3">Tanggal</dt>
            <dd class="col-sm-9">{{ $criticare->created_at->format('d F Y H:i') }}</dd>
        </dl>
    </div>
@endsection
