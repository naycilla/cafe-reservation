@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="p-5 mb-4 bg-white shadow-sm rounded-3 border">
            <h2>Halo, {{ Auth::user()->name }}! </h2>
            <hr>
            <div class="d-flex gap-2">
                <a href="{{ route('reservasi.create') }}" class="btn btn-primary btn-lg">Booking Meja Sekarang</a>
                <a href="{{ route('reservasi.history') }}" class="btn btn-outline-dark btn-lg">Riwayat & Status</a>
            </div>
        </div>
    </div>
</div>
@endsection 