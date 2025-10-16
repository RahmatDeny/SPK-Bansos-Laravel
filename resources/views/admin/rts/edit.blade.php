@extends('layouts.app')

@section('header', 'Edit Data RT')

@section('content')
<div class="w-full max-w-lg mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Formulir Edit RT</h2>
        <a href="{{ route('admin.rts.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-8">
        <form action="{{ route('admin.rts.update', $rt->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="nomor_rt" class="block text-gray-700 text-sm font-bold mb-2">Nomor RT <span class="text-red-500">*</span></label>
                <input type="text" name="nomor_rt" id="nomor_rt" value="{{ old('nomor_rt', $rt->nomor_rt) }}" class="shadow appearance-none border @error('nomor_rt') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: 001">
                @error('nomor_rt')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-6">
                <label for="ketua_rt" class="block text-gray-700 text-sm font-bold mb-2">Nama Ketua RT (Opsional)</label>
                <input type="text" name="ketua_rt" id="ketua_rt" value="{{ old('ketua_rt', $rt->ketua_rt) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Masukkan nama ketua RT">
            </div>
            <div class="flex items-center justify-end">
                <button type="submit" class="bg-accent-orange hover:bg-accent-brown text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection