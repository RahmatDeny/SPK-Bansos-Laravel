@extends('layouts.app')

@section('header', 'Edit Data Kriteria')

@section('content')
@php
    $old_sub_kriteria = old('sub_nama') ? collect(old('sub_nama'))->map(function($item, $key) {
        return (object)['nama_sub' => $item, 'skor' => old('sub_skor')[$key]];
    }) : ($kriteria->subKriterias->isEmpty() ? collect([(object)['nama_sub' => '', 'skor' => '']]) : $kriteria->subKriterias);
@endphp
<div class="w-full max-w-2xl mx-auto" x-data="{ tipe: '{{ old('tipe', $kriteria->tipe) }}', sifat: '{{ old('sifat', $kriteria->sifat) }}', sub_kriteria: {{ $old_sub_kriteria->map(function($sub) { return ['nama' => $sub->nama_sub, 'skor' => $sub->skor]; })->toJson() }} }">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Formulir Edit Kriteria</h2>
        <a href="{{ route('admin.kriterias.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Kembali</a>
    </div>

    <form action="{{ route('admin.kriterias.update', $kriteria->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="bg-white shadow-md rounded-lg p-8 space-y-6">
            <div>
                <label for="nama_kriteria" class="block text-gray-700 text-sm font-bold mb-2">Nama Kriteria <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kriteria" id="nama_kriteria" value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" class="shadow appearance-none border @error('nama_kriteria') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700">
                @error('nama_kriteria') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="bobot" class="block text-gray-700 text-sm font-bold mb-2">Bobot (W) <span class="text-red-500">*</span></label>
                    <input type="number" name="bobot" id="bobot" value="{{ old('bobot', $kriteria->bobot) }}" step="0.01" min="0" max="1" class="shadow appearance-none border @error('bobot') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700">
                    @error('bobot') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="sifat" class="block text-gray-700 text-sm font-bold mb-2">Sifat <span class="text-red-500">*</span></label>
                    <select name="sifat" id="sifat" x-model="sifat" class="shadow appearance-none border @error('sifat') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700"><option value="">Pilih Sifat</option><option value="benefit" @selected(old('sifat', $kriteria->sifat) == 'benefit')>Benefit (Makin tinggi makin baik)</option><option value="cost" @selected(old('sifat', $kriteria->sifat) == 'cost')>Cost (Makin rendah makin baik)</option></select>
                    @error('sifat') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="tipe" class="block text-gray-700 text-sm font-bold mb-2">Tipe Fuzzifikasi <span class="text-red-500">*</span></label>
                <select name="tipe" id="tipe" x-model="tipe" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"><option value="skor_bobot" @selected(old('tipe', $kriteria->tipe) == 'skor_bobot')>Skor Bobot Langsung</option><option value="fuzzy_linear" @selected(old('tipe', $kriteria->tipe) == 'fuzzy_linear')>Fungsi Linear</option></select>
            </div>
            <div x-show="tipe === 'fuzzy_linear'" class="border-t pt-4 space-y-4">
                <p class="text-sm text-gray-600">Gunakan jika nilai mentah berupa angka (misal: penghasilan, jarak).</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="batas_bawah" class="block text-gray-700 text-sm font-bold mb-2">Batas Bawah</label>
                        <input type="number" name="batas_bawah" id="batas_bawah" value="{{ old('batas_bawah', $kriteria->batas_bawah) }}" class="shadow appearance-none border @error('batas_bawah') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700">
                        <p x-show="sifat === 'cost'" class="text-xs text-gray-500 mt-1">Nilai di bawah ini akan mendapat skor 1 (terbaik).</p>
                        <p x-show="sifat === 'benefit'" class="text-xs text-gray-500 mt-1">Nilai di bawah ini akan mendapat skor 0 (terburuk).</p>
                        @error('batas_bawah') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="batas_atas" class="block text-gray-700 text-sm font-bold mb-2">Batas Atas</label>
                        <input type="number" name="batas_atas" id="batas_atas" value="{{ old('batas_atas', $kriteria->batas_atas) }}" class="shadow appearance-none border @error('batas_atas') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700">
                        <p x-show="sifat === 'cost'" class="text-xs text-gray-500 mt-1">Nilai di atas ini akan mendapat skor 0 (terburuk).</p>
                        <p x-show="sifat === 'benefit'" class="text-xs text-gray-500 mt-1">Nilai di atas ini akan mendapat skor 1 (terbaik).</p>
                        @error('batas_atas') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
            <div x-show="tipe === 'skor_bobot'" class="border-t pt-4">
                <p class="text-sm text-gray-600 mb-4">Gunakan jika nilai berupa pilihan kategori (misal: pekerjaan, kondisi rumah).</p>
                <template x-for="(sub, index) in sub_kriteria" :key="index">
                    <div class="flex items-end space-x-2 mb-2">
                        <div class="flex-grow"><label class="block text-gray-700 text-xs font-bold mb-1">Nama Opsi</label><input type="text" :name="'sub_nama['+index+']'" x-model="sub.nama" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm"></div>
                        <div class="w-1/3"><label class="block text-gray-700 text-xs font-bold mb-1">Skor (0-1)</label><input type="number" :name="'sub_skor['+index+']'" x-model="sub.skor" step="0.01" min="0" max="1" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm"></div>
                        <button type="button" @click="sub_kriteria.splice(index, 1)" class="px-3 py-2 bg-red-500 text-white rounded text-sm" x-show="sub_kriteria.length > 1">Hapus</button>
                    </div>
                </template>
                <button type="button" @click="sub_kriteria.push({ nama: '', skor: '' })" class="mt-2 text-sm text-primary-green hover:underline">+ Tambah Opsi</button>
            </div>
            <div class="flex items-center justify-end border-t pt-6 mt-6">
                <button type="submit" class="bg-accent-orange hover:bg-accent-brown text-white font-bold py-2 px-4 rounded">Update Kriteria</button>
            </div>
        </div>
    </form>
</div>
@endsection