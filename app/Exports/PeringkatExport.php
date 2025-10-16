<?php

namespace App\Exports;

use App\Models\Kriteria;
use App\Models\Penduduk;
use App\Models\SubKriteria;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PeringkatExport implements FromView, ShouldAutoSize
{
    public function view(): View
    {
        $peringkat = $this->calculatePeringkat();
        return view('exports.peringkat', ['peringkat' => $peringkat]);
    }

    private function calculatePeringkat()
    {
        $kriterias = Kriteria::with('subKriterias')->get();
        $totalKriteria = $kriterias->count();
        if ($totalKriteria === 0) return collect();

        $penduduks = Penduduk::with(['penilaians.kriteria', 'rt'])
            ->whereHas('penilaians', null, '>=', $totalKriteria)
            ->get();
        if ($penduduks->isEmpty()) return collect();

        $totalBobot = $kriterias->sum('bobot');
        $bobotNormal = [];
        if ($totalBobot > 0) {
            foreach ($kriterias as $kriteria) {
                $bobotNormal[$kriteria->id] = $kriteria->bobot / $totalBobot;
            }
        }

        $subKriteriaMap = SubKriteria::all()->keyBy('id');
        $matriksFuzzifikasi = [];
        foreach ($penduduks as $penduduk) {
            foreach ($kriterias as $kriteria) {
                $penilaian = $penduduk->penilaians->where('kriteria_id', $kriteria->id)->first();
                if (!$penilaian) continue;
                $nilai = $penilaian->nilai;
                $skorFuzzy = 0;
                if ($kriteria->tipe == 'fuzzy_linear') {
                    $b_atas = $kriteria->batas_atas;
                    $b_bawah = $kriteria->batas_bawah;
                    if ($kriteria->sifat == 'cost') {
                        if ($nilai <= $b_bawah) $skorFuzzy = 1;
                        elseif ($nilai >= $b_atas) $skorFuzzy = 0;
                        else $skorFuzzy = ($b_atas - $nilai) / ($b_atas - $b_bawah);
                    } else {
                        if ($nilai <= $b_bawah) $skorFuzzy = 0;
                        elseif ($nilai >= $b_atas) $skorFuzzy = 1;
                        else $skorFuzzy = ($nilai - $b_bawah) / ($b_atas - $b_bawah);
                    }
                } else {
                    $skorFuzzy = $subKriteriaMap->has($nilai) ? $subKriteriaMap[$nilai]->skor : 0;
                }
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
        return $penduduks->map(function ($p) use ($hasilAkhir) {
            $p->skor_akhir = $hasilAkhir[$p->id] ?? 0;
            return $p;
        })->sortByDesc('skor_akhir');
    }
}
