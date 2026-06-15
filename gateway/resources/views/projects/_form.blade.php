<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
    <select name="client_id" required class="w-full border border-gray-300 rounded px-3 py-2">
        <option value="">-- Pilih Client --</option>
        @foreach($clients as $c)
            <option value="{{ $c['id'] }}" @selected(($project['client_id'] ?? null) == $c['id'])>{{ $c['name'] }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
    <input type="text" name="title" value="{{ old('title', $project['title'] ?? '') }}" required
           class="w-full border border-gray-300 rounded px-3 py-2">
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
    <textarea name="description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('description', $project['description'] ?? '') }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
    <select name="status" class="w-full border border-gray-300 rounded px-3 py-2">
        @foreach(['ongoing' => 'Ongoing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
            <option value="{{ $value }}" @selected(($project['status'] ?? 'ongoing') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
        <input type="date" name="start_date" value="{{ old('start_date', isset($project['start_date']) ? substr($project['start_date'], 0, 10) : '') }}"
               class="w-full border border-gray-300 rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Deadline</label>
        <input type="date" name="deadline" value="{{ old('deadline', isset($project['deadline']) ? substr($project['deadline'], 0, 10) : '') }}"
               class="w-full border border-gray-300 rounded px-3 py-2">
    </div>
</div>
