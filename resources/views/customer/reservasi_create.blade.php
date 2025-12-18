@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white p-3">
                <h5 class="mb-0">Buat Reservasi Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('reservasi.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Pilih Cafe</label>
                            <select id="cafe_select" class="form-select">
                                <option value="">-- Pilih Cafe --</option>
                                @foreach($cafes as $cafe)
                                    <option value="{{ $cafe->id }}">{{ $cafe->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Pilih Cabang</label>
                            <select id="branch_select" name="branch_id" class="form-select" disabled>
                                <option value="">--Pilih Cabang--</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Pilih Tipe Meja</label>
                            <select id="type_select" class="form-select" disabled>
                                <option value="">--Pilih Tipe Meja--</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label class="fw-bold">Pilih Meja Tersedia</label>
                            <div id="table_container" class="row border p-3 bg-light rounded" style="min-height: 100px;">
                                <p class="text-muted">Pilih tipe meja untuk melihat nomor meja...</p>
                            </div>
                        </div>
                    </div>

                    <div class="row bg-light p-3 rounded my-3 border">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold text-primary">Tanggal Reservasi</label>
                            <input type="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold text-primary">Jam Mulai</label>
                            <input type="time" name="start_time" class="form-control" required>
                            <small class="text-muted text-italic">*Durasi reservasi standar adalah 2 jam.</small>
                        </div>
                    </div>
                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">Kirim Reservasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('cafe_select').addEventListener('change', function() {
    let cafeId = this.value;
    let branchSelect = document.getElementById('branch_select');
    
    branchSelect.innerHTML = '<option>Loading...</option>';
    branchSelect.disabled = true;

    fetch(`/api/branches/${cafeId}`)
        .then(res => res.json())
        .then(data => {
            branchSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
            data.forEach(branch => {
                branchSelect.innerHTML += `<option value="${branch.id}">${branch.name}</option>`;
            });
            branchSelect.disabled = false;
        });
});

document.getElementById('branch_select').addEventListener('change', function() {
    let branchId = this.value;
    let tableContainer = document.getElementById('table_container');
    
    tableContainer.innerHTML = 'Memuat meja...';

    fetch(`/api/tables/${branchId}`)
        .then(res => res.json())
        .then(data => {
            tableContainer.innerHTML = ''; // Clear
            if(data.length === 0) tableContainer.innerHTML = 'Tidak ada meja tersedia.';
            
            data.forEach(table => {
                tableContainer.innerHTML += `
                    <div class="col-md-3 mb-2">
                        <div class="form-check card p-2">
                            <input class="form-check-input" type="checkbox" name="table_ids[]" value="${table.id}" id="t${table.id}">
                            <label class="form-check-label" for="t${table.id}">
                                Meja ${table.number} (${table.capacity} orang)
                            </label>
                        </div>
                    </div>`;
            });
        });
});
document.getElementById('branch_select').addEventListener('change', function() {
    let branchId = this.value;
    let typeSelect = document.getElementById('type_select');
    
    typeSelect.innerHTML = '<option>Loading...</option>';
    typeSelect.disabled = true;

    fetch(`/api/table-types/${branchId}`)
        .then(res => res.json())
        .then(data => {
            typeSelect.innerHTML = '<option value="">-- Pilih Tipe Meja --</option>';
            data.forEach(t => {
                typeSelect.innerHTML += `<option value="${t.id}">${t.name}</option>`;
            });
            typeSelect.disabled = false;
        });
});

// B. Jika Tipe Meja berubah, ambil Daftar Meja
document.getElementById('type_select').addEventListener('change', function() {
    let branchId = document.getElementById('branch_select').value;
    let typeId = this.value;
    let tableContainer = document.getElementById('table_container');
    
    tableContainer.innerHTML = 'Memuat meja...';

    fetch(`/api/tables/${branchId}/${typeId}`)
        .then(res => res.json())
        .then(data => {
            tableContainer.innerHTML = ''; 
            if(data.length === 0) tableContainer.innerHTML = 'Tidak ada meja tipe ini yang tersedia.';
            
            data.forEach(table => {
                tableContainer.innerHTML += `
                    <div class="col-md-3 mb-2">
                        <div class="form-check card p-2 border-primary">
                            <input class="form-check-input" type="checkbox" name="table_ids[]" value="${table.id}" id="t${table.id}">
                            <label class="form-check-label fw-bold" for="t${table.id}">
                                Meja ${table.number}
                                <br><small class="text-muted">Kapasitas: ${table.capacity}</small>
                            </label>
                        </div>
                    </div>`;
            });
        });
});
</script>
@endsection