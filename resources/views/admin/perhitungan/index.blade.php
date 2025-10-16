@extends('layouts.app')

@section('header', 'Proses Perhitungan Fuzzy SAW')

@section('content')
<div class="w-full">
    <!-- Tombol Proses -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Mulai Perhitungan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div class="p-4 bg-gray-50 rounded-lg"><p class="text-sm text-gray-500">Total Kriteria</p><p class="text-2xl font-bold text-primary-dark">{{ $totalKriteria }}</p></div>
            <div class="p-4 bg-gray-50 rounded-lg"><p class="text-sm text-gray-500">Total Penduduk</p><p class="text-2xl font-bold text-primary-dark">{{ $totalPenduduk }}</p></div>
            <div class="p-4 bg-gray-50 rounded-lg"><p class="text-sm text-gray-500">Penilaian Selesai</p><p class="text-2xl font-bold text-primary-dark">{{ $pendudukLengkap }} / {{ $totalPenduduk }}</p></div>
        </div>
        @if (session('error'))<div class="mt-6 px-4 py-3 leading-normal text-red-700 bg-red-100 rounded-lg" role="alert"><p>{{ session('error') }}</p></div>@endif
        <div class="mt-6 border-t pt-6">
            <form action="{{ route('admin.perhitungan.calculate') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-6 py-3 bg-primary-green hover:bg-primary-dark text-white font-bold rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-green disabled:opacity-50" {{ $pendudukLengkap == 0 ? 'disabled' : '' }}>
                    Jalankan Proses Perhitungan Fuzzy SAW
                </button>
            </form>
            @if($pendudukLengkap == 0 && $totalKriteria > 0)<p class="text-center text-sm text-red-600 mt-2">Tombol nonaktif karena belum ada data penduduk yang penilaiannya lengkap.</p>@endif
        </div>
    </div>

    <!-- Hasil Perhitungan dengan Tab -->
    @php $details = isset($calculationDetails) ? $calculationDetails : session('calculation_details'); @endphp
    @if ($details)
        <div x-data="{ tab: 'peringkat' }" class="bg-white shadow-md rounded-lg">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-6 px-6" aria-label="Tabs">
                    <button @click="tab = 'peringkat'" :class="{ 'border-primary-green text-primary-dark': tab === 'peringkat', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'peringkat' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Peringkat Akhir</button>
                    <button @click="tab = 'fuzzifikasi'" :class="{ 'border-primary-green text-primary-dark': tab === 'fuzzifikasi', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'fuzzifikasi' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Matriks Fuzzifikasi (X)</button>
                    <button @click="tab = 'normalisasi'" :class="{ 'border-primary-green text-primary-dark': tab === 'normalisasi', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'normalisasi' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Matriks Normalisasi (R)</button>
                    <button @click="tab = 'mentah'" :class="{ 'border-primary-green text-primary-dark': tab === 'mentah', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'mentah' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Data Mentah</button>
                </nav>
            </div>
            <div class="p-6">
                <!-- Tab Peringkat Akhir -->
                <div x-show="tab === 'peringkat'">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Hasil Akhir Perankingan</h3>
                    <div class="overflow-x-auto"><table class="min-w-full leading-normal"><thead><tr class="border-b-2 border-gray-200 bg-gray-50"><th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Peringkat</th><th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th><th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Skor Akhir (V)</th></tr></thead><tbody>@foreach ($details['peringkat'] as $p)<tr class="border-b border-gray-200 hover:bg-gray-100"><td class="px-5 py-4 text-sm font-bold">{{ $loop->iteration }}</td><td class="px-5 py-4 text-sm">{{ $p->nama_lengkap }}</td><td class="px-5 py-4 text-sm font-semibold">{{ number_format($p->skor_akhir, 4) }}</td></tr>@endforeach</tbody></table></div>
                </div>
                <!-- Tab Matriks Fuzzifikasi -->
                <div x-show="tab === 'fuzzifikasi'" style="display: none;">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Matriks Keputusan Fuzzy (X)</h3>
                    <div class="overflow-x-auto"><table class="min-w-full leading-normal"><thead><tr class="border-b-2 border-gray-200 bg-gray-50"><th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alternatif</th>@foreach($details['kriterias'] as $k)<th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">C{{ $loop->iteration }}</th>@endforeach</tr></thead><tbody>@foreach($details['penduduks'] as $p)<tr class="border-b border-gray-200 hover:bg-gray-100"><td class="px-5 py-4 text-sm font-semibold">{{ $p->nama_lengkap }}</td>@foreach($details['kriterias'] as $k)<td class="px-5 py-4 text-sm text-center">{{ number_format($details['fuzzifikasi'][$p->id][$k->id] ?? 0, 3) }}</td>@endforeach</tr>@endforeach</tbody></table></div>
                </div>
                <!-- Tab Matriks Normalisasi -->
                <div x-show="tab === 'normalisasi'" style="display: none;">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Matriks Ternormalisasi (R)</h3>
                    <div class="overflow-x-auto"><table class="min-w-full leading-normal"><thead><tr class="border-b-2 border-gray-200 bg-gray-50"><th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alternatif</th>@foreach($details['kriterias'] as $k)<th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">C{{ $loop->iteration }}</th>@endforeach</tr></thead><tbody>@foreach($details['penduduks'] as $p)<tr class="border-b border-gray-200 hover:bg-gray-100"><td class="px-5 py-4 text-sm font-semibold">{{ $p->nama_lengkap }}</td>@foreach($details['kriterias'] as $k)<td class="px-5 py-4 text-sm text-center">{{ number_format($details['normalisasi'][$p->id][$k->id] ?? 0, 3) }}</td>@endforeach</tr>@endforeach</tbody></table></div>
                </div>
                <!-- Tab Data Mentah -->
                <div x-show="tab === 'mentah'" style="display: none;">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Data Mentah Penilaian</h3>
                    <div class="overflow-x-auto"><table class="min-w-full leading-normal"><thead><tr class="border-b-2 border-gray-200 bg-gray-50"><th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alternatif</th>@foreach($details['kriterias'] as $k)<th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ $k->nama_kriteria }}</th>@endforeach</tr></thead><tbody>@foreach($details['penduduks'] as $p)<tr class="border-b border-gray-200 hover:bg-gray-100"><td class="px-5 py-4 text-sm font-semibold">{{ $p->nama_lengkap }}</td>@foreach($details['kriterias'] as $k)<td class="px-5 py-4 text-sm text-center">{{ $details['data_mentah'][$p->id][$k->id] ?? 'N/A' }}</td>@endforeach</tr>@endforeach</tbody></table></div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
