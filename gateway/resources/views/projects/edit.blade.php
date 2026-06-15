@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-lg bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold text-gray-800 mb-4">Edit Project</h1>

    <form method="POST" action="{{ route('projects.update', $project['id']) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('projects._form')
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-medium hover:bg-blue-700">Update</button>
    </form>
</div>
@endsection
