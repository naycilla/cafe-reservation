@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-warning text-dark text-center py-3">
                <h5 class="mb-0 fw-bold">Pembayaran DP Reservasi</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info text-center">
                    <small>Total yang harus dibayar:</small>
                    <h3 class="fw-bold">Rp {{ number_format($reservation->payment->grand_total) }}</h3>
                </div>

                <div class="mb-4">
                    <h6>Informasi Rekening:</h6>
                    <div class="p-3 bg-light rounded border">
                        <strong>Bank BCA</strong><br>
                        No. Rek: 123-456-7890<br>
                        A/N: Cafe Reservasi Indonesia
                    </div>
                </div>

                <form action="{{ route('reservasi.payment.post', $reservation->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Upload Bukti Transfer (.jpg, .png)</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <div class="form-text text-danger">Pastikan foto bukti transfer terlihat jelas.</div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg">Kirim Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection