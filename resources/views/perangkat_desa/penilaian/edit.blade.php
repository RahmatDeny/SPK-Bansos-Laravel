@extends('layouts.app')

@section('header', 'Formulir Penilaian')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Input Nilai Penduduk</h2>
        <a href="{{ route('perangkat.penilaian.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">Kembali</a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 text-sm text-green-800 bg-green-100 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-8">
        <div class="mb-6 border-b border-gray-200 pb-6">
            <h3 class="text-lg font-semibold text-primary-dark mb-4">Detail Penduduk</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                <div><dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt><dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $penduduk->nama_lengkap }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">NIK</dt><dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $penduduk->nik }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">No. Kartu Keluarga</dt><dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $penduduk->kk }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">RT</dt><dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $penduduk->rt->nomor_rt }}</dd></div>
            </dl>
        </div>

        <form action="{{ route('perangkat.penilaian.update', $penduduk->id) }}" method="POST">
            @csrf
            @method('PUT')
            <h3 class="text-lg font-semibold text-primary-dark mb-4">Nilai Kriteria</h3>
            <div class="space-y-5">
                @forelse ($kriterias as $kriteria)
                <div>
                    <label for="nilai-{{ $kriteria->id }}" class="block text-gray-700 text-sm font-bold mb-2">{{ $kriteria->nama_kriteria }}</label>
                    @if ($kriteria->tipe == 'fuzzy_linear')
                        <input type="number" name="nilai[{{ $kriteria->id }}]" id="nilai-{{ $kriteria->id }}" value="{{ old('nilai.' . $kriteria->id, $existingPenilaian[$kriteria->id] ?? '') }}" step="any" class="shadow-sm appearance-none border @error('nilai.' . $kriteria->id) border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700" placeholder="Masukkan nilai mentah (contoh: 700000)">
                    @elseif ($kriteria->tipe == 'skor_bobot')
                        <select name="nilai[{{ $kriteria->id }}]" id="nilai-{{ $kriteria->id }}" class="shadow-sm appearance-none border @error('nilai.' . $kriteria->id) border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700">
                            <option value="">-- Pilih Opsi --</option>
                            @foreach ($kriteria->subKriterias as $sub)
                                <option value="{{ $sub->id }}" @selected((old('nilai.' . $kriteria->id, $existingPenilaian[$kriteria->id] ?? '')) == $sub->id)>
                                    {{ $sub->nama_sub }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    @error('nilai.' . $kriteria->id) <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                @empty
                <div class="text-center text-gray-500 bg-gray-50 p-4 rounded-lg"><p>Belum ada kriteria yang ditambahkan oleh Admin.</p></div>
                @endforelse
            </div>
            @if($kriterias->isNotEmpty())
            <div class="flex items-center justify-end mt-8 border-t pt-6 space-x-4">
                <button type="submit" name="action" value="save_and_exit" class="w-full sm:w-auto px-6 py-2 bg-accent-orange hover:bg-accent-brown text-white font-bold rounded-md">
                    Simpan Penilaian
                </button>
                <button type="submit" name="action" value="save_and_continue" 
                        @if(!$nextIncompletePenduduk) disabled @endif
                        class="w-full sm:w-auto px-6 py-2 bg-primary-green hover:bg-primary-dark text-white font-bold rounded-md disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan & Lanjutkan
                </button>
            </div>
            @if(!$nextIncompletePenduduk)
                <p class="text-right text-xs text-gray-500 mt-2">Semua penduduk berikutnya telah selesai dinilai.</p>
            @endif
            @endif
        </form>
    </div>
</div>
@endsection