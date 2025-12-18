@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Kelola Cafe</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Cafe Baru</button>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nama Cafe</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cafes as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->description }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $c->id }}">Edit</button>
                        <form action="{{ route('cafes.destroy', $c->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="editModal{{ $c->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('cafes.update', $c->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header"><h5>Edit Cafe</h5></div>
                                <div class="modal-body text-start">
                                    <input type="text" name="name" class="form-control mb-2" value="{{ $c->name }}" required>
                                    <textarea name="description" class="form-control" rows="3" > {{ $c->description }}</textarea>
                                </div>
                                <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('cafes.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Tambah Cafe</h5></div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Nama Cafe" required>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan tentang cafe ini..."></textarea>                
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
            </div>
        </form>
    </div>
</div>
@endsection     