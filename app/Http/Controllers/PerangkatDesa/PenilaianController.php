<?php

namespace App\Http\Controllers\PerangkatDesa;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Notifications\PenilaianSelesaiNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $assignedRtIds = $user->rts()->pluck('rts.id')->toArray();
        $totalKriteria = Kriteria::count();

        $query = Penduduk::whereIn('rt_id', $assignedRtIds)
            ->withCount('penilaians')
            ->latest();

        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }

        $penduduks = $query->paginate(10)->withQueryString();

        return view('perangkat_desa.penilaian.index', compact('penduduks', 'totalKriteria'));
    }

    public function edit(Penduduk $penduduk)
    {
        $this->authorizeAccess($penduduk);

        $kriterias = Kriteria::with('subKriterias')->orderBy('id')->get();
        $existingPenilaian = Penilaian::where('penduduk_id', $penduduk->id)
            ->pluck('nilai', 'kriteria_id');

        
        $nextIncompletePenduduk = $this->findNextIncomplete($penduduk);

        return view('perangkat_desa.penilaian.edit', compact('penduduk', 'kriterias', 'existingPenilaian', 'nextIncompletePenduduk'));
    }

    public function update(Request $request, Penduduk $penduduk)
    {
        $this->authorizeAccess($penduduk);
        $kriterias = Kriteria::all();
        $rules = [];
        foreach ($kriterias as $kriteria) {
            $rules['nilai.' . $kriteria->id] = 'required|numeric|min:0';
        }
        $request->validate($rules, ['nilai.*.required' => 'Nilai untuk setiap kriteria wajib diisi.', 'nilai.*.numeric' => 'Nilai harus berupa angka.']);

        DB::transaction(function () use ($request, $penduduk) {
            foreach ($request->nilai as $kriteriaId => $nilai) {
                Penilaian::updateOrCreate(
                    ['penduduk_id' => $penduduk->id, 'kriteria_id' => $kriteriaId],
                    ['nilai' => $nilai]
                );
            }
        });

        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new PenilaianSelesaiNotification(Auth::user(), $penduduk));

        if ($request->input('action') === 'save_and_continue') {
            $nextIncompletePenduduk = $this->findNextIncomplete($penduduk);

            if ($nextIncompletePenduduk) {
                return redirect()->route('perangkat.penilaian.edit', $nextIncompletePenduduk->id)
                    ->with('success', "Nilai untuk '{$penduduk->nama_lengkap}' berhasil disimpan. Melanjutkan ke penduduk berikutnya yang belum dinilai.");
            } else {
                return redirect()->route('perangkat.penilaian.index')
                    ->with('success', "Nilai untuk '{$penduduk->nama_lengkap}' berhasil disimpan. Semua penduduk telah selesai dinilai.");
            }
        }

        return redirect()->route('perangkat.penilaian.index')
            ->with('success', "Nilai untuk penduduk '{$penduduk->nama_lengkap}' berhasil disimpan.");
    }

    private function authorizeAccess(Penduduk $penduduk)
    {
        $assignedRtIds = Auth::user()->rts()->pluck('rts.id')->toArray();
        if (!in_array($penduduk->rt_id, $assignedRtIds)) {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES KE DATA PENDUDUK INI.');
        }
    }

    private function findNextIncomplete(Penduduk $currentPenduduk)
    {
        $user = Auth::user();
        $assignedRtIds = $user->rts()->pluck('rts.id')->toArray();
        $totalKriteria = Kriteria::count();

        if ($totalKriteria == 0) return null;

        
        $pendudukIds = Penduduk::whereIn('rt_id', $assignedRtIds)->latest()->pluck('id');

        
        $currentIndex = $pendudukIds->search($currentPenduduk->id);

        
        if ($currentIndex === false || $currentIndex >= $pendudukIds->count() - 1) {
            return null;
        }

        
        $nextIds = $pendudukIds->slice($currentIndex + 1);

        
        $nextIncomplete = Penduduk::whereIn('id', $nextIds)
            ->withCount('penilaians')
            ->get() 
            ->first(function ($p) use ($totalKriteria) {
                return $p->penilaians_count < $totalKriteria;
            });

        return $nextIncomplete;
    }
}
