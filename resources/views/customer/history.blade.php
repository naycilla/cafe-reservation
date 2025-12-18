@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Reservasi Anda</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Waktu & Tanggal</th>
                        <th>Meja</th>
                        <th>Total DP</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $res)
                    <tr>
                        <td class="ps-3">
                            <span class="fw-bold">{{ \Carbon\Carbon::parse($res->date)->format('d M Y') }}</span><br>
                            <small class="text-muted">{{ date('H:i', strtotime($res->start_time)) }} - {{ date('H:i', strtotime($res->end_time)) }}</small>
                        </td>
                        <td>
                            @foreach($res->tables as $t) 
                                <span class="badge bg-outline-primary border text-primary">Meja {{ $t->number }}</span> 
                            @endforeach
                        </td>
                        <td>
                            <span class="fw-bold text-dark">Rp {{ number_format($res->payment->grand_total, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @php
                                $statusClasses = [
                                    'pending_payment' => 'bg-secondary',
                                    'waiting_confirmation' => 'bg-info text-dark',
                                    'confirmed' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    'cancelled' => 'bg-dark'
                                ];
                                $class = $statusClasses[$res->status] ?? 'bg-warning';
                            @endphp
                            <span class="badge {{ $class }} p-2">
                                {{ strtoupper(str_replace('_', ' ', $res->status)) }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($res->status == 'pending_payment' || $res->status == 'waiting_confirmation' || $res->status == 'confirmed')
                                <form action="{{ route('reservasi.cancel', $res->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin mau batal?')">Cancel</button>
                                </form>

                                <button class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#rescheduleModal{{ $res->id }}">
                                    Reschedule
                                </button>

                                <div class="modal fade" id="rescheduleModal{{ $res->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('reservasi.reschedule', $res->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header"><h5>Reschedule Reservasi</h5></div>
                                                <div class="modal-body text-start">
                                                    <div class="mb-3">
                                                        <label>Pilih Tanggal Baru</label>
                                                        <input type="date" name="date" class="form-control" value="{{ $res->date }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Pilih Jam Baru</label>
                                                        <input type="time" name="start_time" class="form-control" value="{{ $res->start_time }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x d-block mb-2 shadow-sm" style="font-size: 2rem;"></i>
                            Belum ada riwayat reservasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection