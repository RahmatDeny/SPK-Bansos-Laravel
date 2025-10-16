@extends('layouts.app')

@section('header', 'Edit Data Penduduk')

@section('content')
<div class="w-full max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Formulir Edit Penduduk</h2>
        <a href="{{ route('admin.penduduks.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-8">
        <form action="{{ route('admin.penduduks.update', $penduduk->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama_lengkap" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $penduduk->nama_lengkap) }}" class="shadow appearance-none border @error('nama_lengkap') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('nama_lengkap') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="rt_id" class="block text-gray-700 text-sm font-bold mb-2">Domisili RT <span class="text-red-500">*</span></label>
                    <select name="rt_id" id="rt_id" class="shadow appearance-none border @error('rt_id') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="">Pilih RT</option>
                        @foreach($rts as $rt)
                            <option value="{{ $rt->id }}" {{ old('rt_id', $penduduk->rt_id) == $rt->id ? 'selected' : '' }}>RT {{ $rt->nomor_rt }}</option>
                        @endforeach
                    </select>
                    @error('rt_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="nik" class="block text-gray-700 text-sm font-bold mb-2">NIK <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" id="nik" value="{{ old('nik', $penduduk->nik) }}" maxlength="16" class="shadow appearance-none border @error('nik') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('nik') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kk" class="block text-gray-700 text-sm font-bold mb-2">No. Kartu Keluarga <span class="text-red-500">*</span></label>
                    <input type="text" name="kk" id="kk" value="{{ old('kk', $penduduk->kk) }}" maxlength="16" class="shadow appearance-none border @error('kk') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('kk') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea name="alamat" id="alamat" rows="3" class="shadow appearance-none border @error('alamat') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('alamat', $penduduk->alamat) }}</textarea>
                    @error('alamat') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center justify-end mt-6">
                <button type="submit" class="bg-accent-orange hover:bg-accent-brown text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Update Penduduk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection