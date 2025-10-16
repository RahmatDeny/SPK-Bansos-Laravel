@extends('layouts.app')

@section('header', 'Manajemen RT')

@section('content')
<div class="w-full">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar RT</h2>
        <a href="{{ route('admin.rts.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-primary-green rounded-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-green">
            Tambah RT Baru
        </a>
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
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            No
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Nomor RT
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Nama Ketua RT
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rts as $index => $rt)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $rts->firstItem() + $index }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $rt->nomor_rt }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $rt->ketua_rt ?? '-' }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.rts.edit', $rt->id) }}" class="text-accent-orange hover:text-accent-brown">Edit</a>
                                <form action="{{ route('admin.rts.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-5 text-center text-sm text-gray-500">
                            Data RT belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
            {{ $rts->links() }}
        </div>
    </div>
</div>
@endsection