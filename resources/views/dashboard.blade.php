@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h3 class="text-2xl font-semibold text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h3>
        <p class="mt-1 text-gray-600">
            Anda login sebagai <span class="font-semibold capitalize text-primary-green">{{ str_replace('_', ' ', Auth::user()->role) }}</span>.
        </p>
    </div>

    @if(session('error'))
        <div class="mb-8 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Tampilan Dashboard untuk Admin --}}
    @if(Auth::user()->role === 'admin')
    <div>
        <!-- Kartu Statistik -->
        <div class="mb-8">
            <h4 class="text-lg font-semibold text-primary-dark mb-4">Ringkasan Sistem</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                    <div class="bg-blue-100 p-3 rounded-full"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>
                    <div><p class="text-sm text-gray-500">Total Pengguna</p><p class="text-2xl font-bold text-gray-800">{{ $userCount }}</p></div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                    <div class="bg-green-100 p-3 rounded-full"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></div>
                    <div><p class="text-sm text-gray-500">Total RT</p><p class="text-2xl font-bold text-gray-800">{{ $rtCount }}</p></div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                    <div class="bg-yellow-100 p-3 rounded-full"><svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21v-1a6 6 0 00-9-5.197m12 0a12.02 12.02 0 01-3 17.197M12 4.354V1.332a1 1 0 012 0v3.022a1 1 0 01-2 0z"></path></svg></div>
                    <div><p class="text-sm text-gray-500">Total Penduduk</p><p class="text-2xl font-bold text-gray-800">{{ $pendudukCount }}</p></div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                    <div class="bg-indigo-100 p-3 rounded-full"><svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5V3a2 2 0 012-2h2a2 2 0 012 2v2"></path></svg></div>
                    <div><p class="text-sm text-gray-500">Total Kriteria</p><p class="text-2xl font-bold text-gray-800">{{ $kriteriaCount }}</p></div>
                </div>
            </div>
        </div>
        <!-- Progres Penilaian & Notifikasi -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h4 class="text-lg font-semibold text-primary-dark mb-4">Progres Penilaian</h4>
                @if($pendudukCount > 0)
                    @php $adminPercentage = ($penilaianSelesai / $pendudukCount) * 100; @endphp
                    <div x-data="{ progressWidth: '0%', currentPercentage: 0 }" x-init="() => {
                        const targetPercentage = {{ $adminPercentage }};
                        const duration = 1000;
                        const intervalTime = 15;
                        const increment = targetPercentage / (duration / intervalTime);
                        
                        let interval = setInterval(() => {
                            if (currentPercentage >= targetPercentage) {
                                currentPercentage = targetPercentage;
                                progressWidth = targetPercentage + '%';
                                clearInterval(interval);
                            } else {
                                currentPercentage += increment;
                                progressWidth = currentPercentage + '%';
                            }
                        }, intervalTime);
                    }">
                        <p class="text-sm text-gray-600">Sebanyak <span class="font-bold">{{ $penilaianSelesai }}</span> dari <span class="font-bold">{{ $pendudukCount }}</span> penduduk telah selesai dinilai.</p>
                        <div class="w-full bg-gray-200 rounded-full h-4 mt-3">
                            <div class="bg-primary-green h-4 rounded-full" :style="{ width: progressWidth }"></div>
                        </div>
                        <p class="text-right text-sm font-semibold mt-1" x-text="currentPercentage.toFixed(1) + '%'"></p>
                    </div>
                @else
                    <p class="text-sm text-gray-500">Belum ada data penduduk untuk dinilai.</p>
                @endif
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h4 class="text-lg font-semibold text-primary-dark mb-4">Aktivitas Terbaru</h4>
                <div class="space-y-4">
                    @forelse($latestNotifications as $notification)
                        <div class="text-sm border-l-4 border-accent-orange pl-4">
                            <p class="text-gray-700">{{ $notification->data['message'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Tidak ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Tampilan Dashboard untuk Perangkat Desa --}}
    @if(Auth::user()->role === 'perangkat_desa')
    <div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 items-start">
            <!-- Info Tugas -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h4 class="text-lg font-semibold text-primary-dark mb-4">Wilayah Tugas Anda</h4>
                @if(Auth::user()->rts->isNotEmpty())
                    <p class="text-gray-600 mb-3">Anda bertanggung jawab untuk melakukan penilaian pada penduduk di wilayah berikut:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(Auth::user()->rts as $rt)
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">RT {{ $rt->nomor_rt }}</span>
                        @endforeach
                    </div>
                @else
                    <p class="text-accent-brown">Anda belum ditugaskan ke RT manapun. Silakan hubungi Admin.</p>
                @endif
            </div>
            <!-- Progres Penilaian Pribadi -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h4 class="text-lg font-semibold text-primary-dark mb-4">Progres Penilaian Anda</h4>
                @if($totalPendudukDiRt > 0)
                    @php $perangkatPercentage = ($penilaianSelesaiDiRt / $totalPendudukDiRt) * 100; @endphp
                    <div x-data="{ progressWidth: '0%', currentPercentage: 0 }" x-init="() => {
                        const targetPercentage = {{ $perangkatPercentage }};
                        const duration = 1000;
                        const intervalTime = 15;
                        const increment = targetPercentage / (duration / intervalTime);
                        
                        let interval = setInterval(() => {
                            if (currentPercentage >= targetPercentage) {
                                currentPercentage = targetPercentage;
                                progressWidth = targetPercentage + '%';
                                clearInterval(interval);
                            } else {
                                currentPercentage += increment;
                                progressWidth = currentPercentage + '%';
                            }
                        }, intervalTime);
                    }">
                        <p class="text-sm text-gray-600">Anda telah menyelesaikan <span class="font-bold">{{ $penilaianSelesaiDiRt }}</span> dari <span class="font-bold">{{ $totalPendudukDiRt }}</span> penduduk di wilayah Anda.</p>
                        <div class="w-full bg-gray-200 rounded-full h-4 mt-3">
                            <div class="bg-primary-green h-4 rounded-full" :style="{ width: progressWidth }"></div>
                        </div>
                        <p class="text-right text-sm font-semibold mt-1" x-text="currentPercentage.toFixed(1) + '%'"></p>
                    </div>
                @else
                    <p class="text-sm text-gray-500">Tidak ada data penduduk yang ditugaskan kepada Anda.</p>
                @endif
            </div>
        </div>
        <!-- Akses Cepat -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-lg font-semibold text-primary-dark mb-4">Akses Cepat</h4>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('perangkat.penilaian.index') }}" class="w-full sm:w-auto text-center px-6 py-3 bg-accent-orange hover:bg-accent-brown text-white font-bold rounded-md">
                    Mulai Penilaian
                </a>
                <a href="{{ route('hasil.index') }}" class="w-full sm:w-auto text-center px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-md">
                    Lihat Hasil Akhir
                </a>
            </div>
        </div>
    </div>
    @endif
@endsection