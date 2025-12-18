@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-bold">Tambah Meja Baru</div>
                <div class="card-body">
                    <form action="{{ route('tables.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih Tipe Meja</label>
                            <select name="table_type_id" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Tipe --</option>
                                @foreach($tableTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Meja</label>
                            <input type="text" name="number" class="form-control" placeholder="Contoh: S01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="capacity" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Simpan Meja</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">No. Meja</th>
                                <th>Tipe</th>
                                <th>Kapasitas</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tables as $t)
                            <tr>
                                <td class="ps-3 fw-bold">{{ $t->number }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $t->type->name }}</span>
                                </td>
                                <td>{{ $t->capacity }} Orang</td>
                                <td>
                                    <span class="badge {{ $t->status == 'available' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $t->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('tables.delete', $t->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection