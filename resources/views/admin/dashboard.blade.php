@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="admin-card">
        <h5>Selamat datang, {{ auth()->user()->name }}</h5>
        <p class="text-muted mb-0">Kelola konten website KSE UNSRI melalui menu di sidebar.</p>
    </div>
@endsection
