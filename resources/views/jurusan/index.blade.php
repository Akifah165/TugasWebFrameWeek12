@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Tabel Jurusan</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Jurusan</th>
                    <th>Dekan</th>
                    <th>Jumlah Mahasiswa</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jurusans as $j)
                <tr>
                    <td>{{ $j->nama_jurusan }}</td>
                    <td>{{ $j->nama_dekan }}</td>
                    <td>{{ $j->jumlah_mahasiswa }}</td>
                    <td>
                        @if($j->file)
                            <a href="{{ asset('storage/'.$j->file) }}" target="_blank" class="btn btn-sm btn-primary">
                                Lihat File
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
