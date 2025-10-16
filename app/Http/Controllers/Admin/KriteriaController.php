<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::latest()->paginate(10);
        return view('admin.kriterias.index', compact('kriterias'));
    }

    public function create()
    {
        return view('admin.kriterias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255|unique:kriterias,nama_kriteria',
            'bobot' => 'required|numeric|min:0',
            'sifat' => ['required', Rule::in(['benefit', 'cost'])],
            'tipe' => ['required', Rule::in(['fuzzy_linear', 'skor_bobot'])],
            'batas_bawah' => 'required_if:tipe,fuzzy_linear|nullable|numeric|min:0',
            'batas_atas' => 'required_if:tipe,fuzzy_linear|nullable|numeric|gt:batas_bawah',
            'sub_nama.*' => 'required_if:tipe,skor_bobot|nullable|string',
            'sub_skor.*' => 'required_if:tipe,skor_bobot|nullable|numeric|min:0|max:1',
        ]);

        DB::transaction(function () use ($request) {
            $kriteria = Kriteria::create([
                'nama_kriteria' => $request->nama_kriteria,
                'bobot' => $request->bobot,
                'sifat' => $request->sifat,
                'tipe' => $request->tipe,
                'batas_bawah' => $request->tipe === 'fuzzy_linear' ? $request->batas_bawah : null,
                'batas_atas' => $request->tipe === 'fuzzy_linear' ? $request->batas_atas : null,
            ]);

            if ($request->tipe === 'skor_bobot' && $request->has('sub_nama')) {
                foreach ($request->sub_nama as $index => $nama) {
                    if (!empty($nama)) {
                        $kriteria->subKriterias()->create([
                            'nama_sub' => $nama,
                            'skor' => $request->sub_skor[$index],
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.kriterias.index')
            ->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        $kriteria->load('subKriterias');
        return view('admin.kriterias.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama_kriteria' => ['required', 'string', 'max:255', Rule::unique('kriterias')->ignore($kriteria->id)],
            'bobot' => 'required|numeric|min:0',
            'sifat' => ['required', Rule::in(['benefit', 'cost'])],
            'tipe' => ['required', Rule::in(['fuzzy_linear', 'skor_bobot'])],
            'batas_bawah' => 'required_if:tipe,fuzzy_linear|nullable|numeric|min:0',
            'batas_atas' => 'required_if:tipe,fuzzy_linear|nullable|numeric|gt:batas_bawah',
            'sub_nama.*' => 'required_if:tipe,skor_bobot|nullable|string',
            'sub_skor.*' => 'required_if:tipe,skor_bobot|nullable|numeric|min:0|max:1',
        ]);

        DB::transaction(function () use ($request, $kriteria) {
            $kriteria->update([
                'nama_kriteria' => $request->nama_kriteria,
                'bobot' => $request->bobot,
                'sifat' => $request->sifat,
                'tipe' => $request->tipe,
                'batas_bawah' => $request->tipe === 'fuzzy_linear' ? $request->batas_bawah : null,
                'batas_atas' => $request->tipe === 'fuzzy_linear' ? $request->batas_atas : null,
            ]);

            // Hapus sub kriteria lama dan buat yang baru (metode sederhana dan aman)
            $kriteria->subKriterias()->delete();
            if ($request->tipe === 'skor_bobot' && $request->has('sub_nama')) {
                foreach ($request->sub_nama as $index => $nama) {
                    if (!empty($nama)) {
                        $kriteria->subKriterias()->create([
                            'nama_sub' => $nama,
                            'skor' => $request->sub_skor[$index],
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.kriterias.index')
            ->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        if ($kriteria->penilaians()->exists()) {
            return redirect()->route('admin.kriterias.index')
                ->with('error', 'Gagal menghapus! Kriteria ini sudah digunakan dalam data penilaian.');
        }
        $kriteria->delete();
        return redirect()->route('admin.kriterias.index')
            ->with('success', 'Data kriteria berhasil dihapus.');
    }
}
