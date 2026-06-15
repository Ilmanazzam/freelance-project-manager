@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-2">Selamat datang, {{ session('user')['name'] ?? '' }}!</h1>
<p class="text-gray-600">Role: <span class="font-medium">{{ session('user')['role'] ?? '' }}</span></p>

<div class="mt-8 p-6 bg-white rounded-lg shadow text-gray-500">
    Dashboard proyek akan ditampilkan di sini.
</div>
@endsection
