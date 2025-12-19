@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Tambah Jurusan</h3>

        <form action="{{ route('jurusan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama Dekan</label>
                <input type="text" name="nama_dekan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jumlah Mahasiswa</label>
                <input type="number" name="jumlah_mahasiswa" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>File (opsional)</label>
                <input type="file" name="file" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>
@endsection
