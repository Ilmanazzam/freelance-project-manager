@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
<div class="max-w-lg bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold text-gray-800 mb-4">Tambah Project</h1>

    <form method="POST" action="{{ route('projects.store') }}" class="space-y-4">
        @csrf
        @include('projects._form')
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-medium hover:bg-blue-700">Simpan</button>
    </form>
</div>
@endsection
