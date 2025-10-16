@extends('layouts.app')

@section('header', 'Hasil Perankingan')

@section('content')
<div class="w-full">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-2">
                <h2 class="text-2xl font-semibold text-gray-800">Hasil Akhir Perankingan Penerima Bantuan</h2>
                
                @if($peringkat->isNotEmpty() && Auth::user()->role === 'admin')
                <div class="flex-shrink-0 flex flex-col sm:flex-row gap-2 w-full sm:w-auto mt-4 sm:mt-0">
                    <a href="{{ route('admin.hasil.exportExcel') }}" class="w-full sm:w-auto text-center px-4 py-2 text-sm font-medium text-white bg-primary-green rounded-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-green">
                        Export ke Excel
                    </a>
                    <a href="{{ route('admin.hasil.exportPdf') }}" class="w-full sm:w-auto text-center px-4 py-2 text-sm font-medium text-white bg-accent-brown rounded-md hover:bg-accent-orange focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-brown">
                        Export ke PDF
                    </a>
                </div>
                @endif
            </div>
            <p class="text-gray-600">Berikut adalah hasil perankingan penduduk berdasarkan skor tertinggi.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="border-b-2 border-gray-200 bg-gray-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Peringkat</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIK</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">RT</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Skor Akhir (V)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peringkat as $penduduk)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->nama_lengkap }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->nik }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->rt->nomor_rt }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">{{ number_format($penduduk->skor_akhir, 4) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-5 text-center text-sm text-gray-500">
                            Belum ada data yang dapat dihitung. Pastikan data kriteria dan penilaian penduduk sudah lengkap.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection