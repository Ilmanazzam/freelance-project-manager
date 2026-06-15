@extends('layouts.app')

@section('title', $project['title'])

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ $project['title'] }}</h1>
        <p class="text-sm text-gray-500">{{ $project['client']['name'] ?? '-' }}</p>
    </div>
    <div class="space-x-2">
        <a href="{{ route('projects.edit', $project['id']) }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm font-medium hover:bg-gray-300">Edit Project</a>
        <a href="{{ route('projects.index') }}" class="text-blue-600 text-sm hover:underline">← Kembali</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div>
            <dt class="text-gray-500">Status</dt>
            <dd class="font-medium">{{ $project['status'] }}</dd>
        </div>
        <div>
            <dt class="text-gray-500">Deadline</dt>
            <dd class="font-medium">{{ $project['deadline'] ? substr($project['deadline'], 0, 10) : '-' }}</dd>
        </div>
        <div class="col-span-2">
            <dt class="text-gray-500">Deskripsi</dt>
            <dd>{{ $project['description'] ?? '-' }}</dd>
        </div>
    </dl>
</div>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Milestones</h2>

    <table class="w-full text-sm mb-4">
        <thead class="text-left text-gray-500 border-b">
            <tr>
                <th class="py-2">Judul</th>
                <th class="py-2">Due Date</th>
                <th class="py-2">Status</th>
                <th class="py-2 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($project['milestones'] ?? [] as $milestone)
            <tr>
                <td class="py-2">{{ $milestone['title'] }}</td>
                <td class="py-2">{{ $milestone['due_date'] ? substr($milestone['due_date'], 0, 10) : '-' }}</td>
                <td class="py-2">
                    <span class="text-xs px-2 py-0.5 rounded
                        @class([
                            'bg-gray-100 text-gray-600' => $milestone['status'] === 'pending',
                            'bg-blue-100 text-blue-700' => $milestone['status'] === 'in_progress',
                            'bg-green-100 text-green-700' => $milestone['status'] === 'done',
                        ])">
                        {{ $milestone['status'] }}
                    </span>
                </td>
                <td class="py-2 text-right space-x-2">
                    <a href="{{ route('projects.milestones.edit', [$project['id'], $milestone['id']]) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('projects.milestones.destroy', [$project['id'], $milestone['id']]) }}" class="inline" onsubmit="return confirm('Hapus milestone ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="py-4 text-center text-gray-400">Belum ada milestone.</td></tr>
            @endforelse
        </tbody>
    </table>

    <form method="POST" action="{{ route('projects.milestones.store', $project['id']) }}" class="flex flex-wrap gap-2 items-end border-t pt-4">
        @csrf
        <div class="flex-1 min-w-[150px]">
            <label class="block text-xs text-gray-500 mb-1">Judul</label>
            <input type="text" name="title" required class="w-full border border-gray-300 rounded px-2 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Due Date</label>
            <input type="date" name="due_date" class="border border-gray-300 rounded px-2 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded px-2 py-1.5 text-sm">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="done">Done</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-blue-700">+ Tambah</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Invoices</h2>

    <table class="w-full text-sm mb-4">
        <thead class="text-left text-gray-500 border-b">
            <tr>
                <th class="py-2">Jumlah</th>
                <th class="py-2">Terbit</th>
                <th class="py-2">Jatuh Tempo</th>
                <th class="py-2">Status</th>
                <th class="py-2 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($project['invoices'] ?? [] as $invoice)
            <tr>
                <td class="py-2">Rp {{ number_format($invoice['amount'], 0, ',', '.') }}</td>
                <td class="py-2">{{ $invoice['issued_date'] ? substr($invoice['issued_date'], 0, 10) : '-' }}</td>
                <td class="py-2">{{ $invoice['due_date'] ? substr($invoice['due_date'], 0, 10) : '-' }}</td>
                <td class="py-2">
                    <span class="text-xs px-2 py-0.5 rounded
                        @class([
                            'bg-yellow-100 text-yellow-700' => $invoice['status'] === 'unpaid',
                            'bg-green-100 text-green-700' => $invoice['status'] === 'paid',
                            'bg-red-100 text-red-700' => $invoice['status'] === 'overdue',
                        ])">
                        {{ $invoice['status'] }}
                    </span>
                </td>
                <td class="py-2 text-right space-x-2">
                    <a href="{{ route('projects.invoices.edit', [$project['id'], $invoice['id']]) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('projects.invoices.destroy', [$project['id'], $invoice['id']]) }}" class="inline" onsubmit="return confirm('Hapus invoice ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="py-4 text-center text-gray-400">Belum ada invoice.</td></tr>
            @endforelse
        </tbody>
    </table>

    <form method="POST" action="{{ route('projects.invoices.store', $project['id']) }}" class="flex flex-wrap gap-2 items-end border-t pt-4">
        @csrf
        <div>
            <label class="block text-xs text-gray-500 mb-1">Jumlah (Rp)</label>
            <input type="number" name="amount" step="0.01" min="0" required class="border border-gray-300 rounded px-2 py-1.5 text-sm w-32">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Terbit</label>
            <input type="date" name="issued_date" class="border border-gray-300 rounded px-2 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Jatuh Tempo</label>
            <input type="date" name="due_date" class="border border-gray-300 rounded px-2 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded px-2 py-1.5 text-sm">
                <option value="unpaid">Unpaid</option>
                <option value="paid">Paid</option>
                <option value="overdue">Overdue</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-blue-700">+ Tambah</button>
    </form>
</div>
@endsection
