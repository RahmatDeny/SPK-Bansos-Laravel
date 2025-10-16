@extends('layouts.app')

@section('header', 'Penilaian Alternatif')

@section('content')
<div class="w-full">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar Penduduk</h2>
        <p class="text-gray-600 mt-1">Berikut adalah daftar penduduk di RT yang menjadi tanggung jawab Anda.</p>
        
        <div class="mt-4">
            <form action="{{ route('perangkat.penilaian.index') }}" method="GET" class="w-full sm:w-1/3">
                <input type="text" name="search" placeholder="Cari nama penduduk..." value="{{ request('search') }}" class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-sm">
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 leading-normal text-green-700 bg-green-100 rounded-lg" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="border-b-2 border-gray-200 bg-gray-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIK</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">RT</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status Penilaian</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penduduks as $penduduk)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->nama_lengkap }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->nik }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->rt->nomor_rt }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm">
                            @if($penduduk->penilaians_count == $totalKriteria && $totalKriteria > 0)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Lengkap
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Belum Lengkap ({{ $penduduk->penilaians_count }}/{{ $totalKriteria }})
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('perangkat.penilaian.edit', $penduduk->id) }}" class="text-white bg-accent-orange hover:bg-accent-brown px-3 py-1 rounded text-xs">
                                Input Nilai
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-5 text-center text-sm text-gray-500">
                            Tidak ada data penduduk yang ditugaskan kepada Anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
            {{ $penduduks->links() }}
        </div>
    </div>
</div>
@endsection