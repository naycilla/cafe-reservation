@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Status Meja Cabang</h4>
            <p class="text-muted">Cabang: {{ Auth::user()->branch->name }}</p>
        </div>
        
        <form action="{{ route('staff.tables') }}" method="GET" class="d-flex gap-2">
            <input type="date" name="date" value="{{ $date }}" class="form-control shadow-sm">
            <button type="submit" class="btn btn-primary shadow-sm px-4">Cek</button>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex gap-4 bg-white p-3 rounded shadow-sm border">
                <div class="d-flex align-items-center">
                    <div class="bg-success rounded-circle me-2" style="width: 15px; height: 15px;"></div>
                    <small>Tersedia</small>
                </div>
                <div class="d-flex align-items-center">
                    <div class="bg-danger rounded-circle me-2" style="width: 15px; height: 15px;"></div>
                    <small>Sudah Dipesan (Booked)</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @foreach($tables as $table)
            @php
                // Cek apakah ID meja ini ada di dalam daftar meja yang sudah dipesan
                $isBooked = in_array($table->id, $bookedTableIds);
                $cardClass = $isBooked ? 'border-danger bg-light-danger' : 'border-success bg-light-success';
                $badgeClass = $isBooked ? 'bg-danger' : 'bg-success';
                $statusText = $isBooked ? 'BOOKED' : 'AVAILABLE';
            @endphp
            
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card h-100 shadow-sm border-2 {{ $cardClass }}">
                    <div class="card-body text-center py-4">
                        <h3 class="fw-bold mb-1">#{{ $table->number }}</h3>
                        <div class="small text-muted mb-3">{{ $table->type->name }}</div>
                        
                        <span class="badge {{ $badgeClass }} w-100 p-2">
                            {{ $statusText }}
                        </span>
                        
                        @if(!$isBooked)
                             <small class="text-muted d-block mt-2">Kapasitas: {{ $table->capacity }}</small>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .bg-light-success { background-color: #f0fff4; }
    .bg-light-danger { background-color: #fff5f5; }
    .border-success { border-color: #28a745 !important; }
    .border-danger { border-color: #dc3545 !important; }
</style>
@endsection