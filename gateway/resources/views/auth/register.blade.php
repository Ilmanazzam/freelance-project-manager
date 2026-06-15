@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded-lg p-8 mt-12">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Akun Freelancer</h1>

    <form method="POST" action="{{ route('register.attempt') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white rounded py-2 font-medium hover:bg-blue-700">
            Daftar
        </button>
    </form>

    <p class="mt-4 text-sm text-gray-600 text-center">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
    </p>
</div>
@endsection
