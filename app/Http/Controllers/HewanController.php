<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    private array $messages = [
        'required' => ':attribute wajib diisi.',
        'max' => ':attribute maksimal :max karakter/ukuran.',
        'integer' => ':attribute harus berupa angka bulat.',
        'min' => ':attribute minimal :min.',
        'image' => ':attribute harus berupa gambar.',
        'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
    ];

    private array $attributes = [
        'gambar' => 'Gambar',
        'nama_hewan' => 'Nama Hewan',
        'jenis' => 'Jenis',
        'usia' => 'Usia',
        'pemilik' => 'Pemilik',
        'ras_spesies' => 'Ras/Spesies',
    ];

    private function toDataUri($file): string
    {
        return 'data:'.$file->getMimeType().';base64,'.base64_encode(file_get_contents($file->getRealPath()));
    }

    private function rules(bool $gambarWajib): array
    {
        return [
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'nama_hewan' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'usia' => 'required|integer|min:0|max:100',
            'pemilik' => 'required|string|max:100',
            'ras_spesies' => 'required|string|max:100',
        ];
    }

    public function index()
    {
        $hewans = Hewan::orderBy('id_hewan')->get();
        return view('hewan.index', compact('hewans'));
    }

    public function create()
    {
        return view('hewan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages, $this->attributes);

        $data['gambar'] = $this->toDataUri($request->file('gambar'));
        Hewan::create($data);

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function show(Hewan $hewan)
    {
        return view('hewan.show', compact('hewan'));
    }

    public function edit(Hewan $hewan)
    {
        return view('hewan.edit', compact('hewan'));
    }

    public function update(Request $request, Hewan $hewan)
    {
        $data = $request->validate($this->rules(false), $this->messages, $this->attributes);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->toDataUri($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $hewan->update($data);

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        $hewan->delete();

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $hewans = Hewan::orderBy('id_hewan')->get();
        return Pdf::loadView('hewan.pdf', compact('hewans'))
            ->setPaper('a4', 'landscape')
            ->stream('laporan-data-hewan.pdf');
    }
}
