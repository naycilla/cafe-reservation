@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold mb-1 text-primary">Staff Dashboard</h1>
            <p class="mb-5 text-muted">Cabang: {{ Auth::user()->branch->name ?? 'Semua Cabang' }}</p>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <a href="{{ route('staff.index') }}" class="card h-100 shadow-sm border-0 text-decoration-none hover-shadow transition">
                        <div class="card-body p-5">
                            <div class="display-4 text-warning mb-3"><i class="bi bi-clipboard-check"></i></div>
                            <h4 class="fw-bold text-dark">Verifikasi Reservasi</h4>
                        </div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('staff.tables') }}" class="card h-100 shadow-sm border-0 text-decoration-none hover-shadow transition">
                        <div class="card-body p-5">
                            <div class="display-4 text-info mb-3"><i class="bi bi-grid-3x3-gap"></i></div>
                            <h4 class="fw-bold text-dark">Status Meja</h4>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection