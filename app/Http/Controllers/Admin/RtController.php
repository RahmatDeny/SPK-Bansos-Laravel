<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RtController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rts = Rt::latest()->paginate(10);
        return view('admin.rts.index', compact('rts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.rts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_rt' => 'required|string|max:3|unique:rts,nomor_rt',
            'ketua_rt' => 'nullable|string|max:255',
        ]);

        Rt::create($request->all());

        return redirect()->route('admin.rts.index')
                         ->with('success', 'Data RT berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Rt  $rt
     * @return \Illuminate\Http\Response
     */
    public function show(Rt $rt)
    {
        // Tidak digunakan untuk CRUD sederhana, bisa diabaikan
        return redirect()->route('admin.rts.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Rt  $rt
     * @return \Illuminate\Http\Response
     */
    public function edit(Rt $rt)
    {
        return view('admin.rts.edit', compact('rt'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Rt  $rt
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Rt $rt)
    {
        $request->validate([
            'nomor_rt' => [
                'required',
                'string',
                'max:3',
                Rule::unique('rts')->ignore($rt->id),
            ],
            'ketua_rt' => 'nullable|string|max:255',
        ]);

        $rt->update($request->all());

        return redirect()->route('admin.rts.index')
                         ->with('success', 'Data RT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Rt  $rt
     * @return \Illuminate\Http\Response
     */
    public function destroy(Rt $rt)
    {
        // Pencegahan penghapusan jika RT memiliki relasi
        if ($rt->penduduks()->exists() || $rt->users()->exists()) {
            return redirect()->route('admin.rts.index')
                             ->with('error', 'Gagal menghapus! RT ini masih memiliki data penduduk atau pengguna terkait.');
        }

        $rt->delete();

        return redirect()->route('admin.rts.index')
                         ->with('success', 'Data RT berhasil dihapus.');
    }
}