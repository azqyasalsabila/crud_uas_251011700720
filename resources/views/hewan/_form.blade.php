@php $h = $hewan ?? null; @endphp

<div class="row g-3">
    @foreach ([
        'nama_hewan' => ['Nama Hewan', 'text'],
        'jenis' => ['Jenis (Kucing, Anjing, Burung...)', 'text'],
        'usia' => ['Usia (tahun)', 'number'],
        'pemilik' => ['Pemilik', 'text'],
        'ras_spesies' => ['Ras/Spesies', 'text'],
    ] as $name => [$label, $type])
        <div class="col-md-6">
            <label class="form-label">{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $name }}" @if($type === 'number') min="0" @endif
                   value="{{ old($name, $h->$name ?? '') }}"
                   class="form-control @error($name) is-invalid @enderror">
            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach

    <div class="col-md-6">
        <label class="form-label">Gambar @if($h) <small class="text-muted">(kosongkan jika tidak diganti)</small> @endif</label>
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($h && $h->gambar)
            <img src="{{ asset('storage/'.$h->gambar) }}" class="mt-2 rounded" style="height:90px" alt="">
        @endif
    </div>
</div>

<div class="mt-4">
    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="{{ route('hewan.index') }}" class="btn btn-secondary">Batal</a>
</div>
