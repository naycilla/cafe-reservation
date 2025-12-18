@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Manajemen Cabang</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBranch">+ Cabang Baru</button>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Brand Cafe</th>
                    <th>Nama Cabang</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Jam operasional</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branches as $b)
                <tr>
                    <td>{{ $b->cafe->name ?? 'N/A' }}</td>
                    <td>{{ $b->name }}</td>
                    <td>{{ $b->address }}</td>
                    <td>{{ $b->city }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $b->opening_time }} - {{ $b->closing_time }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.branches.delete', $b->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus cabang?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addBranch" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.branches.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Tambah Cabang Baru</h5></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih Brand Cafe</label>
                        <select name="cafe_id" class="form-select" required>
                            @foreach($cafes as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Nama Cabang</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Cabang Dago" required>
                    </div>
                    <div class="mb-3">
                        <label>Alamat</label>
                        <input type="text" name="address" class="form-control" placeholder="Contoh: Jl. Dago No. 123" required>
                    </div>
                    <div class="mb-3">
                        <label>Kota</label>
                        <input type="text" name="city" class="form-control" placeholder="Contoh: Bandung" required>
                    </div>
                                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Buka</label>
                        <input type="time" name="opening_time" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Tutup</label>
                        <input type="time" name="closing_time" class="form-control" required>
                    </div>
                </div>

                </div>
                <div class="modal-footer"><button class="btn btn-primary w-100">Simpan Cabang</button></div>
            </div>
        </form>
    </div>
</div>
@endsection