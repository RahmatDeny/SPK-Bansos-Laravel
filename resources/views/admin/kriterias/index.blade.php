@extends('layouts.app')

@section('header', 'Manajemen Data Kriteria')

@section('content')
<div class="w-full">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar Kriteria Penilaian</h2>
        <a href="{{ route('admin.kriterias.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-primary-green rounded-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-green">
            Tambah Kriteria Baru
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 leading-normal text-green-700 bg-green-100 rounded-lg" role="alert"><p>{{ session('success') }}</p></div>
    @endif
    @if (session('error'))
        <div class="mb-4 px-4 py-3 leading-normal text-red-700 bg-red-100 rounded-lg" role="alert"><p>{{ session('error') }}</p></div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="border-b-2 border-gray-200 bg-gray-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Kriteria</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Bobot (W)</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Sifat</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe Fuzzifikasi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kriterias as $kriteria)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $kriteria->nama_kriteria }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $kriteria->bobot }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $kriteria->sifat === 'benefit' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($kriteria->sifat) }}</span></td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $kriteria->tipe == 'fuzzy_linear' ? 'Fungsi Linear' : 'Skor Bobot' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.kriterias.edit', $kriteria->id) }}" class="text-accent-orange hover:text-accent-brown">Edit</a>
                                <form action="{{ route('admin.kriterias.destroy', $kriteria->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-5 text-center text-sm text-gray-500">Data kriteria belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">{{ $kriterias->links() }}</div>
    </div>
</div>
@endsection