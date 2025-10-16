@extends('layouts.app')

@section('header', 'Edit Pengguna')

@section('content')
<div class="w-full max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Formulir Edit Pengguna</h2>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-8" x-data="{ role: '{{ old('role', $user->role) }}' }">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="shadow appearance-none border @error('name') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('name') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="shadow appearance-none border @error('email') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('email') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password Baru</label>
                    <input type="password" name="password" id="password" class="shadow appearance-none border @error('password') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <p class="text-gray-600 text-xs italic mt-2">Kosongkan jika tidak ingin mengubah password.</p>
                    @error('password') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="md:col-span-2">
                    <label for="role" class="block text-gray-700 text-sm font-bold mb-2">Role <span class="text-red-500">*</span></label>
                    <select name="role" id="role" x-model="role" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="perangkat_desa" @selected(old('role', $user->role) == 'perangkat_desa')>Perangkat Desa</option>
                        <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
                    </select>
                </div>
                <div class="md:col-span-2" x-show="role === 'perangkat_desa'">
                    <label for="rt_ids" class="block text-gray-700 text-sm font-bold mb-2">Tugaskan ke RT <span class="text-red-500">*</span></label>
                    <select name="rt_ids[]" id="rt_ids" multiple class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline h-32">
                        @foreach($rts as $rt)
                            <option value="{{ $rt->id }}" {{ in_array($rt->id, old('rt_ids', $userRtIds)) ? 'selected' : '' }}>RT {{ $rt->nomor_rt }}</option>
                        @endforeach
                    </select>
                    <p class="text-gray-600 text-xs italic mt-2">Anda bisa memilih lebih dari satu RT dengan menahan tombol Ctrl (atau Cmd di Mac) lalu klik.</p>
                    @error('rt_ids') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center justify-end mt-6">
                <button type="submit" class="bg-accent-orange hover:bg-accent-brown text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Update Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection