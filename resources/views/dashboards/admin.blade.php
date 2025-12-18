@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Administrator Panel</h2>
            <p class="text-muted">Kelola brand cafe dan akun manager pusat di sini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="display-4 text-primary mb-3"><i class="bi bi-shop"></i></div>
                    <h4>Manajemen Cafe</h4>
                    <p class="text-muted small">Tambah brand cafe baru atau edit deskripsi brand.</p>
                    <a href="{{ route('cafes.index') }}" class="btn btn-primary px-4 mt-2">Kelola Cafe</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="display-4 text-warning mb-3"><i class="bi bi-person-badge"></i></div>
                    <h4>Akun Manager</h4>
                    <p class="text-muted small">Daftarkan akun Manager yang akan mengelola tiap cafe.</p>
                    <a href="{{ route('managers.index') }}" class="btn btn-warning px-4 mt-2">Kelola Manager</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4 text-info mb-3"><i class="bi bi-geo-alt"></i></div>
                <h4>Data Cabang</h4>
                <p class="text-muted small">Kelola lokasi dan alamat cabang tiap cafe.</p>
                <a href="{{ route('admin.branches.index') }}" class="btn btn-info text-white px-4 mt-2">Kelola Cabang</a>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection