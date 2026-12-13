@extends('layouts.admin')
@section('title', 'Data Hewan Peliharaan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('hewan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Data</a>
            <a href="{{ route('hewan.pdf') }}" target="_blank" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        </div>

        <div class="table-responsive">
            <table id="tabel-hewan" class="table table-striped table-hover align-middle w-100">
                <thead class="table-light">
                <tr>
                    <th>No</th><th>ID Hewan</th><th>Gambar</th><th>Nama Hewan</th>
                    <th>Jenis</th><th>Usia</th><th>Pemilik</th><th>Ras/Spesies</th><th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($hewans as $h)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $h->id_hewan }}</td>
                        <td>
                            @if ($h->gambar)
                                <img src="{{ asset('storage/'.$h->gambar) }}" class="thumb" alt="">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $h->nama_hewan }}</td>
                        <td>{{ $h->jenis }}</td>
                        <td>{{ $h->usia }} thn</td>
                        <td>{{ $h->pemilik }}</td>
                        <td>{{ $h->ras_spesies }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('hewan.show', $h) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('hewan.edit', $h) }}" class="btn btn-sm btn-success" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('hewan.destroy', $h) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data {{ $h->nama_hewan }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabel-hewan').DataTable({
            language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', zeroRecords: 'Data tidak ditemukan',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' } },
            columnDefs: [{ orderable: false, targets: [2, 8] }]
        });
    });
</script>
@endpush
