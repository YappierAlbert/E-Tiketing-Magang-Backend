<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">
                Buat Permohonan
            </h1>
            <p class="text-gray-500">
                Silakan isi data permohonan dengan benar.
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label for="instance_name" class="block font-medium mb-2">
                            Nama Instansi
                        </label>
                        <input id="instance_name" type="text" name="instance_name" value="{{ old('instance_name') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            placeholder="Contoh: Dinas Komunikasi dan Informatika">
                        @error('instance_name')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block font-medium mb-2">
                            Jenis Permohonan
                        </label>
                        <select id="category_id" name="category_id" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">
                                -- Pilih Jenis Permohonan --
                            </option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                    ({{ $category->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="block font-medium mb-2">
                            Judul Permohonan
                        </label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Masukkan judul permohonan">
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block font-medium mb-2">
                            Deskripsi
                        </label>
                        <textarea id="description" name="description" rows="6" class="w-full border-gray-300 rounded-md shadow-sm"
                            placeholder="Jelaskan kebutuhan permohonan">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="attachment" class="block font-medium mb-2">
                            File Lampiran
                        </label>
                        <input id="attachment" type="file" name="attachment"
                            class="w-full border border-gray-300 rounded-md p-2">
                        <p class="text-sm text-gray-500 mt-1">
                            Maksimal 10 MB.
                            Format: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.
                        </p>
                        @error('attachment')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('tickets.index') }}" class="px-5 py-2 bg-gray-200 rounded-md">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Ajukan Permohonan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
