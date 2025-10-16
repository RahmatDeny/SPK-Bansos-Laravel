<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PendudukImport;
use Maatwebsite\Excel\Validators\ValidationException;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = Penduduk::with('rt')->latest();

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('kk', 'like', "%{$search}%");
            });
        }

        // Fitur Filter berdasarkan RT
        if ($request->filled('rt_id')) {
            $query->where('rt_id', $request->rt_id);
        }

        $penduduks = $query->paginate(10)->withQueryString();
        $rts = Rt::orderBy('nomor_rt')->get();

        return view('admin.penduduks.index', compact('penduduks', 'rts'));
    }

    public function create()
    {
        $rts = Rt::orderBy('nomor_rt')->get();
        return view('admin.penduduks.create', compact('rts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|digits:16|unique:penduduks,nik',
            'kk' => 'required|string|digits:16',
            'alamat' => 'required|string',
            'rt_id' => 'required|exists:rts,id',
        ]);

        Penduduk::create($request->all());

        return redirect()->route('admin.penduduks.index')
            ->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function edit(Penduduk $penduduk)
    {
        $rts = Rt::orderBy('nomor_rt')->get();
        return view('admin.penduduks.edit', compact('penduduk', 'rts'));
    }

    public function update(Request $request, Penduduk $penduduk)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => [
                'required',
                'string',
                'digits:16',
                Rule::unique('penduduks')->ignore($penduduk->id),
            ],
            'kk' => 'required|string|digits:16',
            'alamat' => 'required|string',
            'rt_id' => 'required|exists:rts,id',
        ]);

        $penduduk->update($request->all());

        return redirect()->route('admin.penduduks.index')
            ->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Penduduk $penduduk)
    {
        if ($penduduk->penilaians()->exists()) {
            return redirect()->route('admin.penduduks.index')
                ->with('error', 'Gagal menghapus! Penduduk ini sudah memiliki data penilaian.');
        }

        $penduduk->delete();

        return redirect()->route('admin.penduduks.index')
            ->with('success', 'Data penduduk berhasil dihapus.');
    }

    public function showImportForm()
    {
        return view('admin.penduduks.import');
    }

    public function downloadTemplate()
    {
        $path = public_path('templates/template_penduduk.xlsx');
        return response()->download($path);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new PendudukImport, $request->file('file'));
        } catch (ValidationException $e) {
            $failures = $e->failures();
            return redirect()->route('admin.penduduks.import.form')->with('import_errors', $failures);
        }

        return redirect()->route('admin.penduduks.index')->with('success', 'Data penduduk berhasil diimpor.');
    }
}
