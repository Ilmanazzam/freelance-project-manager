@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
<div class="max-w-lg bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold text-gray-800 mb-1">Edit Invoice</h1>
    <p class="text-sm text-gray-500 mb-4">{{ $project['title'] }}</p>

    <form method="POST" action="{{ route('projects.invoices.update', [$project['id'], $invoice['id']]) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah (Rp)</label>
            <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $invoice['amount']) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Terbit</label>
                <input type="date" name="issued_date" value="{{ old('issued_date', substr($invoice['issued_date'] ?? '', 0, 10)) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jatuh Tempo</label>
                <input type="date" name="due_date" value="{{ old('due_date', substr($invoice['due_date'] ?? '', 0, 10)) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded px-3 py-2">
                @foreach(['unpaid' => 'Unpaid', 'paid' => 'Paid', 'overdue' => 'Overdue'] as $value => $label)
                    <option value="{{ $value }}" @selected($invoice['status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-medium hover:bg-blue-700">Update</button>
            <a href="{{ route('projects.show', $project['id']) }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
@endsection
