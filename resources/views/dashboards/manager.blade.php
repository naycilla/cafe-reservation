@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-primary">Manager Dashboard</h2>
            <p class="text-muted">Pantau performa cabang dan kelola staff operasional.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h1 text-success mb-3"><i class="bi bi-people"></i></div>
                    <h5>Manajemen Staff</h5>
                    <p class="small text-muted">Kelola akun staff operasional cabang.</p>
                    <a href="{{ route('employee.index') }}" class="btn btn-sm btn-outline-success w-100 mt-2">Buka</a>            
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h1 text-success mb-3"><i class="bi bi-people"></i></div>
                    <h5>Manajemen Meja</h5>
                    <p class="small text-muted">Kelola meja.</p>
                    <a href="{{ route('tables.index') }}" class="btn btn-sm btn-outline-success w-100 mt-2">Buka</a>            
                </div>
            </div>
        </div>
    </div>

</div>


@endsection