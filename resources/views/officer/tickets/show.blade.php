@php
    use App\Models\Ticket;
@endphp

<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <a href="{{ route('officer.tickets.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                ← Kembali ke Tugas Saya
            </a>

            <h1 class="mt-2 text-2xl font-bold text-gray-800">
                Detail Permohonan
            </h1>
        </div>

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
                        {{ $ticket->assignedOfficer?->name }}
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

            <div class="mt-6 rounded-lg bg-white p-6 shadow">
                <h2 class="text-lg font-semibold">
                    Upload Hasil Pengerjaan
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Upload dokumen yang sudah selesai diproses oleh petugas.
                </p>
                <form action="{{ route('officer.tickets.result', $ticket) }}" method="POST"
                    enctype="multipart/form-data" class="mt-4">
                    @csrf
                    <input type="file" name="attachment" required class="block w-full rounded-lg border p-2">
                    @error('attachment')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit" class="mt-4 rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                        Upload Hasil
                    </button>
                </form>
            </div>

            <div class="mt-6 rounded-lg bg-white p-6 shadow">
                <h2 class="text-lg font-semibold text-gray-800">
                    Update Status
                </h2>

                <div class="mt-4 flex flex-wrap gap-3">
                    @if ($ticket->status === Ticket::STATUS_IN_PROGRESS)
                        <form action="{{ route('officer.tickets.status', $ticket) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ Ticket::STATUS_REJECTED }}">
                            <button type="submit" class="rounded-lg bg-red-600 px-5 py-2 text-white hover:bg-red-700">
                                Tolak
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>


</x-app-layout>
