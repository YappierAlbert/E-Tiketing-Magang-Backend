<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <a href="{{ route('helpdesk.tickets.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                ← Kembali
            </a>

            <h1 class="mt-2 text-2xl font-bold text-gray-800">
                Detail Permohonan
            </h1>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-lg bg-white p-6 shadow">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">
                        Nomor Ticket
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->ticket_number }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Status
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->status }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Instansi
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->instance_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Pemohon
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->user->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Kategori
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->category->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Petugas
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->assignedOfficer?->name ?? 'Belum ditugaskan' }}
                    </p>
                </div>
            </div>

            <div class="mt-6">
                <p class="text-sm text-gray-500">
                    Judul
                </p>

                <p class="font-semibold">
                    {{ $ticket->title }}
                </p>
            </div>

            <div class="mt-6">
                <p class="text-sm text-gray-500">
                    Deskripsi
                </p>

                <div class="mt-2 rounded-lg bg-gray-50 p-4">
                    {{ $ticket->description }}
                </div>
            </div>

            <div class="mt-6">
                <p class="text-sm text-gray-500">
                    Lampiran
                </p>

                <div class="mt-2 space-y-2">
                    @forelse ($ticket->attachments as $attachment)
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                {{ $attachment->original_name }}
                            </div>

                            <a href="{{ route('attachments.download', $attachment) }}"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                Download
                            </a>
                        </div>

                    @empty
                        <p class="text-sm text-gray-500">
                            Tidak ada lampiran.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-lg bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-gray-800">
                Penugasan Petugas
            </h2>

            <form action="{{ route('helpdesk.tickets.assign', $ticket) }}" method="POST" class="mt-4">

                @csrf
                @method('PUT')
                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-gray-700">
                        Pilih Petugas
                    </label>

                    <select name="assigned_to" id="assigned_to" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">
                            -- Pilih Petugas --
                        </option>

                        @foreach ($officers as $officer)
                            <option value="{{ $officer->id }}" @selected($ticket->assigned_to == $officer->id)>
                                {{ $officer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="mt-4 rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                    Tugaskan Petugas
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
