@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i> Verifikasi Reservasi Masuk</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Tanggal & Meja</th>
                            <th>Bukti Bayar</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                        <tr>
                            <td class="ps-3">
                                <strong>{{ $res->customer->name }}</strong><br>
                                <small class="text-muted">{{ $res->customer->phone }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">{{ date('d M Y', strtotime($res->date)) }}</span><br>
                                <small>Meja: {{ $res->tables->pluck('number')->implode(', ') }}</small>
                            </td>
                            <td>
                                @php $detail = $res->payment->paymentDetails->first(); @endphp
                                @if($detail && $detail->image_proof)
                                    <a href="{{ asset('storage/' . $detail->image_proof) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $detail->image_proof) }}" width="80" class="img-thumbnail">
                                    </a>
                                @else
                                    <span class="text-muted small italic">Belum Upload</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $res->status == 'confirmed' ? 'bg-success' : ($res->status == 'waiting_confirmation' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ strtoupper(str_replace('_', ' ', $res->status)) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($res->status == 'waiting_confirmation')
                                    <form action="{{ route('reservasi.update', $res->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button class="btn btn-sm btn-success px-3">ACC</button>
                                    </form>
                                    
                                    <form action="{{ route('reservasi.update', $res->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <button class="btn btn-sm btn-outline-danger px-3">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted small">- Selesai -</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">Belum ada reservasi yang masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection