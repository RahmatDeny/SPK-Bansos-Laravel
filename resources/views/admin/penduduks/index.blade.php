@extends('layouts.app')

@section('header', 'Manajemen Data Penduduk')

@section('content')
<div class="w-full">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar Penduduk</h2>
        <div class="flex-shrink-0 flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.penduduks.import.form') }}" class="w-full sm:w-auto text-center px-4 py-2 text-sm font-medium text-accent-brown bg-yellow-100 rounded-md hover:bg-yellow-200 border border-yellow-300">
                Impor Data
            </a>
            <a href="{{ route('admin.penduduks.create') }}" class="w-full sm:w-auto text-center px-4 py-2 text-sm font-medium text-white bg-primary-green rounded-md hover:bg-primary-dark">
                Tambah Penduduk Baru
            </a>
        </div>
    </div>

    <!-- Form Filter dan Pencarian -->
    <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
        <div>
            <form action="{{ route('admin.penduduks.index') }}" method="GET">
                <label for="search" class="block text-sm font-medium text-gray-700">Pencarian:</label>
                <input type="text" name="search" id="search" placeholder="Cari nama, NIK, atau KK..." value="{{ request('search') }}" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-green/50">
                <button type="submit" class="hidden">Cari</button>
            </form>
        </div>
        <div>
            <form action="{{ route('admin.penduduks.index') }}" method="GET">
                <label for="rt_id" class="block text-sm font-medium text-gray-700">Filter berdasarkan RT:</label>
                <select name="rt_id" id="rt_id" onchange="this.form.submit()" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md py-2 pl-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-primary-green/50">
                    <option value="">Semua RT</option>
                    @foreach($rts as $rt)
                        <option value="{{ $rt->id }}" {{ request('rt_id') == $rt->id ? 'selected' : '' }}>
                            RT {{ $rt->nomor_rt }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 leading-normal text-green-700 bg-green-100 rounded-lg" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 px-4 py-3 leading-normal text-red-700 bg-red-100 rounded-lg" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="border-b-2 border-gray-200 bg-gray-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIK</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No. KK</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">RT</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alamat</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penduduks as $penduduk)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->nama_lengkap }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->nik }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->kk }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penduduk->rt->nomor_rt }}</td>
                        <td class="px-5 py-4 text-sm text-gray-900 break-words max-w-xs">{{ $penduduk->alamat }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.penduduks.edit', $penduduk->id) }}" class="text-accent-orange hover:text-accent-brown">Edit</a>
                                <form action="{{ route('admin.penduduks.destroy', $penduduk->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data penduduk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-5 text-center text-sm text-gray-500">
                            Tidak ada penduduk yang cocok dengan filter yang dipilih.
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