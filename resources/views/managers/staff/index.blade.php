@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Manajemen Staff (Employee)</h4>
            <p class="text-muted small">Kelola akun operasional untuk tiap cabang</p>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="bi bi-person-plus me-1"></i> Tambah Staff
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama & Kontak</th>
                        <th>Email</th>
                        <th>Cabang Tugas</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staffs as $s)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold">{{ $s->name }}</div>
                            <small class="text-muted">{{ $s->phone }}</small>
                        </td>
                        <td>{{ $s->email }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $s->branch->name ?? 'Belum Ditugaskan' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('employee.delete', $s->id) }}" 
                               class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus staff ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Belum ada data staff terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('employee.store') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Daftarkan Staff Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama staff" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Login)</label>
                        <input type="email" name="email" class="form-control" placeholder="staff@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812xxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penempatan Cabang</label>
                        <select name="branch_id" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Cabang --</option>
                            @foreach($branches as $b)
                            @if($b->id == Auth::user()->branch_id)
                                <option value="{{ $b->id }}" selected>{{ $b->name }}</option>
                            @endif
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Akun Staff</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection