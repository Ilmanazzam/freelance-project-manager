@extends('layouts.app')

@section('title', 'Edit Milestone')

@section('content')
<div class="max-w-lg bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold text-gray-800 mb-1">Edit Milestone</h1>
    <p class="text-sm text-gray-500 mb-4">{{ $project['title'] }}</p>

    <form method="POST" action="{{ route('projects.milestones.update', [$project['id'], $milestone['id']]) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
            <input type="text" name="title" value="{{ old('title', $milestone['title']) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('description', $milestone['description']) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date', substr($milestone['due_date'] ?? '', 0, 10)) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded px-3 py-2">
                    @foreach(['pending' => 'Pending', 'in_progress' => 'In Progress', 'done' => 'Done'] as $value => $label)
                        <option value="{{ $value }}" @selected($milestone['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-medium hover:bg-blue-700">Update</button>
            <a href="{{ route('projects.show', $project['id']) }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
@endsection
