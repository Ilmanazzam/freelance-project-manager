@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Projects</h1>
    <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700">
        + Tambah Project
    </a>
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($projects as $project)
    <a href="{{ route('projects.show', $project['id']) }}" class="block bg-white rounded-lg shadow p-5 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-2">
            <h2 class="font-semibold text-gray-800">{{ $project['title'] }}</h2>
            <span class="text-xs px-2 py-0.5 rounded
                @class([
                    'bg-blue-100 text-blue-700' => $project['status'] === 'ongoing',
                    'bg-green-100 text-green-700' => $project['status'] === 'completed',
                    'bg-gray-100 text-gray-600' => $project['status'] === 'cancelled',
                ])">
                {{ $project['status'] }}
            </span>
        </div>
        <p class="text-sm text-gray-500">{{ $project['client']['name'] ?? '-' }}</p>
        <p class="text-xs text-gray-400 mt-2">Deadline: {{ $project['deadline'] ? substr($project['deadline'], 0, 10) : '-' }}</p>
    </a>
    @empty
    <p class="text-gray-400 col-span-full text-center py-8">Belum ada project.</p>
    @endforelse
</div>
@endsection
