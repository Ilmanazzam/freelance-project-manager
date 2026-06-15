@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Clients</h1>
    <a href="{{ route('clients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700">
        + Tambah Client
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left text-gray-600">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Perusahaan</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Telepon</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($clients as $client)
            <tr>
                <td class="px-4 py-3 font-medium text-gray-800">{{ $client['name'] }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $client['company'] ?? '-' }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $client['email'] ?? '-' }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $client['phone'] ?? '-' }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('clients.edit', $client['id']) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('clients.destroy', $client['id']) }}" class="inline" onsubmit="return confirm('Hapus client ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada client.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
