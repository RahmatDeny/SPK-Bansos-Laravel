<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Penduduk;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class PerhitunganController extends Controller
{
    public function index()
    {
        $totalKriteria = Kriteria::count();
        $penduduks = Penduduk::withCount('penilaians')->get();

        $pendudukLengkap = $penduduks->filter(function ($penduduk) use ($totalKriteria) {
            return $penduduk->penilaians_count == $totalKriteria && $totalKriteria > 0;
        })->count();

        $totalPenduduk = $penduduks->count();

        return view('admin.perhitungan.index', compact('totalKriteria', 'totalPenduduk', 'pendudukLengkap'));
    }

    public function calculate(Request $request)
    {
        $kriterias = Kriteria::with('subKriterias')->get();
        $totalKriteria = $kriterias->count();
        $penduduks = Penduduk::with(['penilaians.kriteria', 'rt'])
            ->whereHas('penilaians', null, '>=', $totalKriteria)
            ->get();

        if ($kriterias->isEmpty() || $penduduks->isEmpty()) {
            return redirect()->route('admin.perhitungan.index')
                ->with('error', 'Data kriteria atau data penduduk yang dinilai lengkap belum tersedia.');
        }

        $totalBobot = $kriterias->sum('bobot');
        $bobotNormal = [];
        if ($totalBobot > 0) {
            foreach ($kriterias as $kriteria) {
                $bobotNormal[$kriteria->id] = $kriteria->bobot / $totalBobot;
            }
        }

        $subKriteriaMap = SubKriteria::all()->keyBy('id');
        $matriksDataMentah = [];
        foreach ($penduduks as $penduduk) {
            foreach ($kriterias as $kriteria) {
                $penilaian = $penduduk->penilaians->where('kriteria_id', $kriteria->id)->first();
                if ($penilaian) {
                    if ($kriteria->tipe == 'skor_bobot') {
                        $matriksDataMentah[$penduduk->id][$kriteria->id] = $subKriteriaMap[$penilaian->nilai]->nama_sub ?? 'N/A';
                    } else {
                        $matriksDataMentah[$penduduk->id][$kriteria->id] = $penilaian->nilai;
                    }
                }
            }
        }

        $matriksFuzzifikasi = [];
        foreach ($penduduks as $penduduk) {
            foreach ($kriterias as $kriteria) {
                $penilaian = $penduduk->penilaians->where('kriteria_id', $kriteria->id)->first();
                if (!$penilaian) continue;
                $nilai = $penilaian->nilai;
                $skorFuzzy = 0;
                if ($kriteria->tipe == 'fuzzy_linear') {
                    $b_atas = $kriteria->batas_atas; $b_bawah = $kriteria->batas_bawah;
                    if ($kriteria->sifat == 'cost') {
                        if ($nilai <= $b_bawah) $skorFuzzy = 1; elseif ($nilai >= $b_atas) $skorFuzzy = 0; else $skorFuzzy = ($b_atas - $nilai) / ($b_atas - $b_bawah);
                    } else {
                        if ($nilai <= $b_bawah) $skorFuzzy = 0; elseif ($nilai >= $b_atas) $skorFuzzy = 1; else $skorFuzzy = ($nilai - $b_bawah) / ($b_atas - $b_bawah);
                    }
                } else { $skorFuzzy = $subKriteriaMap[$nilai]->skor ?? 0; }
                $matriksFuzzifikasi[$penduduk->id][$kriteria->id] = $skorFuzzy;
            }
        }

        $maxValues = [];
        foreach ($kriterias as $kriteria) {
            $kolomNilai = array_column($matriksFuzzifikasi, $kriteria->id);
            $maxValues[$kriteria->id] = !empty($kolomNilai) ? max($kolomNilai) : 1;
        }
        $matriksNormalisasi = [];
        foreach ($matriksFuzzifikasi as $pId => $kriteriaVals) {
            foreach ($kriteriaVals as $kId => $nilai) {
                $max = $maxValues[$kId];
                $matriksNormalisasi[$pId][$kId] = $max > 0 ? $nilai / $max : 0;
            }
        }

        $hasilAkhir = [];
        foreach ($matriksNormalisasi as $pId => $nilaiNormal) {
            $skorTotal = 0;
            foreach ($nilaiNormal as $kId => $nilai) {
                $skorTotal += $nilai * ($bobotNormal[$kId] ?? 0);
            }
            $hasilAkhir[$pId] = $skorTotal;
        }

        $peringkat = $penduduks->map(function ($p) use ($hasilAkhir) {
            $p->skor_akhir = $hasilAkhir[$p->id] ?? 0;
            return $p;
        })->sortByDesc('skor_akhir');

        $calculationDetails = [
            'kriterias' => $kriterias,
            'penduduks' => $penduduks,
            'peringkat' => $peringkat,
            'data_mentah' => $matriksDataMentah,
            'fuzzifikasi' => $matriksFuzzifikasi,
            'normalisasi' => $matriksNormalisasi,
        ];

        return view('admin.perhitungan.index', [
            'totalKriteria' => $totalKriteria,
            'totalPenduduk' => Penduduk::count(),
            'pendudukLengkap' => $penduduks->count(),
            'calculationDetails' => $calculationDetails,
        ]);
    }
}
