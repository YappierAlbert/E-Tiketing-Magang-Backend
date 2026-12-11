<div class="space-y-5">
    <div>
        <label class="block mb-2">Kode Kategori</label>
        <input type="text" name="code" value="{{ old('code', $category->code ?? '') }}"
            class="w-full rounded border px-3 py-2">
        @error('code')
            <div class="text-red-600">
                {{ $message }}
            </div>
        @enderror
    </div>
    <div>
        <label class="block mb-2">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
            class="w-full rounded border px-3 py-2">
        @error('name')
            <div class="text-red-600 text-sm">
                {{ $message }}
            </div>
        @enderror
    </div>
    <div>
        <label class="block mb-2">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full rounded border px-3 py-2">{{ old('description', $category->description ?? '') }}</textarea>
    </div>
    <button class="bg-blue-600 text-white px-5 py-2 rounded">Simpan</button>
</div>
