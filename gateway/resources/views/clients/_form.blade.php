<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
    <input type="text" name="name" value="{{ old('name', $client['name'] ?? '') }}" required
           class="w-full border border-gray-300 rounded px-3 py-2">
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Perusahaan</label>
    <input type="text" name="company" value="{{ old('company', $client['company'] ?? '') }}"
           class="w-full border border-gray-300 rounded px-3 py-2">
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $client['email'] ?? '') }}"
           class="w-full border border-gray-300 rounded px-3 py-2">
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
    <input type="text" name="phone" value="{{ old('phone', $client['phone'] ?? '') }}"
           class="w-full border border-gray-300 rounded px-3 py-2">
</div>
