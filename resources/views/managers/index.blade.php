@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Kelola Akun Manager</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addManager">+ Tambah Manager</button>
    </div>

    <table class="table bg-white shadow-sm border">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Kontak</th>
                <th>Cabang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($managers as $m)
            <tr>
                <td>{{ $m->name }}</td>
                <td>
                    {{ $m->email }}<br>
                    <small class="text-muted">{{ $m->phone ?? '-' }}</small>
                </td>
                <td>
                    <span class="badge bg-info text-dark">
                        {{ $m->branch->name ?? 'Pusat/Semua Cabang' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('managers.delete', $m->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="modal fade" id="addManager" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('managers.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Tambah Manager Baru</h5></div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>No. HP</label>
                        <input type="text" name="phone" class="form-control"  required>
                    </div>
                    <div class="mb-2">
                        <label>Tugaskan ke Cabang</label>
                        <select name="branch_id" class="form-select">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary w-100">Simpan Akun Manager</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection