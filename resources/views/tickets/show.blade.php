<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">
                Detail Permohonan
            </h1>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-500 text-sm">
                        Nomor Ticket
                    </p>

                    <p class="font-semibold text-lg">
                        {{ $ticket->ticket_number }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">
                        Status
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->status }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">
                        Instansi
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->instance_name }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">
                        Kategori
                    </p>

                    <p class="font-semibold">
                        {{ $ticket->category->name }}
                    </p>
                </div>

                <div class="col-span-2">
                    <p class="text-gray-500 text-sm">
                        Judul
                    </p>
                    <p class="font-semibold">
                        {{ $ticket->title }}
                    </p>
                </div>

                <div class="col-span-2">
                    <p class="text-gray-500 text-sm">
                        Deskripsi
                    </p>
                    <p class="whitespace-pre-line">
                        {{ $ticket->description }}
                    </p>
                </div>

                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Lampiran
                    </h3>

                    <div class="mt-2 space-y-2">
                        @forelse ($ticket->attachments as $attachment)
                            <div class="flex items-center justify-between rounded-lg border bg-white p-3">
                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ $attachment->original_name }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ number_format($attachment->file_size / 1024, 2) }} KB
                                    </p>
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

            <div class="mt-6">
                <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
