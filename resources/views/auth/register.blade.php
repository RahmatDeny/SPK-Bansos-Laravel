@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center w-full bg-background-light" style="height: 100dvh; overflow: hidden;">
    <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-lg shadow-md mx-4">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-primary-dark">SPK Bansos Desa</h1>
            <p class="text-gray-500">Silakan login untuk melanjutkan</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="text-sm font-medium text-gray-700">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                       class="w-full px-3 py-2 mt-1 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm focus:ring-primary-green focus:border-primary-green">
                @error('email')
                    <span class="text-sm text-red-600" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div>
                <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full px-3 py-2 mt-1 border @error('password') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm focus:ring-primary-green focus:border-primary-green">
                @error('password')
                    <span class="text-sm text-red-600" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }}
                           class="w-4 h-4 text-primary-green border-gray-300 rounded focus:ring-primary-green">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">Ingat Saya</label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-primary-green hover:underline">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <div>
                <button type="submit" class="w-full px-4 py-2 text-white bg-primary-green rounded-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-green">
                    Login
                </button>
            </div>
             @if (Route::has('register'))
                <p class="text-sm text-center text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-primary-green hover:underline">
                        Daftar di sini
                    </a>
                </p>
            @endif
        </form>
    </div>
</div>
@endsection