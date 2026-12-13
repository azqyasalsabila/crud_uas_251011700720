@extends('layouts.admin')
@section('title', 'Detail Hewan')

@section('content')
<div class="card shadow-sm border-0"><div class="card-body">
    <div class="row">
        <div class="col-md-4 mb-3">
            @if ($hewan->gambar)
                <img src="{{ asset('storage/'.$hewan->gambar) }}" class="img-fluid rounded" alt="">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:220px;font-size:4rem">🐶</div>
            @endif
        </div>
        <div class="col-md-8">
            <table class="table">
                <tr><th width="180">ID Hewan</th><td>{{ $hewan->id_hewan }}</td></tr>
                <tr><th>Nama Hewan</th><td>{{ $hewan->nama_hewan }}</td></tr>
                <tr><th>Jenis</th><td>{{ $hewan->jenis }}</td></tr>
                <tr><th>Usia</th><td>{{ $hewan->usia }} tahun</td></tr>
                <tr><th>Pemilik</th><td>{{ $hewan->pemilik }}</td></tr>
                <tr><th>Ras/Spesies</th><td>{{ $hewan->ras_spesies }}</td></tr>
            </table>
            <a href="{{ route('hewan.edit', $hewan) }}" class="btn btn-success">Edit</a>
            <a href="{{ route('hewan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div></div>
@endsection
