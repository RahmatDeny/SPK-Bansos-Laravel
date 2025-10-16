@extends('layouts.app')

@section('header', 'Impor Data Penduduk')

@section('content')
<div class="w-full max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Formulir Impor Data</h2>
        <a href="{{ route('admin.penduduks.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-8">
        <!-- Menampilkan Error Validasi -->
        @if (session('import_errors'))
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                <p class="font-bold mb-2">Gagal Mengimpor Data!</p>
                <p>Terdapat beberapa kesalahan pada file yang Anda unggah. Silakan perbaiki dan coba lagi.</p>
                <ul class="mt-3 list-disc list-inside text-sm">
                    @foreach (session('import_errors') as $failure)
                        <li>
                            Baris {{ $failure->row() }}: {{ $failure->errors()[0] }} (Nilai: '{{ $failure->values()[$failure->attribute()] ?? '' }}')
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Instruksi -->
        <div class="mb-6 p-4 border rounded-md bg-gray-50 text-sm text-gray-700">
            <h3 class="font-semibold mb-2">Petunjuk Impor Data:</h3>
            <ol class="list-decimal list-inside space-y-2">
                <li>Unduh template file Excel dengan menekan tombol di bawah.</li>
                <li>Isi data penduduk sesuai dengan kolom yang tersedia. Pastikan kolom header (`nama_lengkap`, `nik`, `kk`, `alamat`, `nomor_rt`) tidak diubah.</li>
                <li>Kolom `nomor_rt` harus diisi dengan nomor RT yang sudah terdaftar di sistem (contoh: `001`).</li>
                <li>Setelah selesai, simpan file dan unggah melalui formulir di bawah ini.</li>
            </ol>
            <div class="mt-4">
                <a href="{{ route('admin.penduduks.template') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                    Unduh Template
                </a>
            </div>
        </div>

        <!-- Form Upload -->
        <form action="{{ route('admin.penduduks.import.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="file" class="block text-gray-700 text-sm font-bold mb-2">Pilih File Excel/CSV <span class="text-red-500">*</span></label>
                <input type="file" name="file" id="file" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-green file:text-white hover:file:bg-primary-dark">
                @error('file')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center justify-end mt-8 border-t pt-6">
                <button type="submit" class="bg-primary-green hover:bg-primary-dark text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Impor Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection