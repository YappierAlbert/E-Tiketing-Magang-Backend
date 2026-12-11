<x-app-layout>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">
                    Permohonan Saya
                </h1>
                <p class="text-gray-500">
                    Daftar seluruh permohonan yang Anda ajukan.
                </p>
            </div>

            <a href="{{ route('tickets.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                + Buat Permohonan
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            No
                        </th>
                        <th class="px-4 py-3 text-left">
                            Ticket
                        </th>
                        <th class="px-4 py-3 text-left">
                            Instansi
                        </th>
                        <th class="px-4 py-3 text-left">
                            Kategori
                        </th>
                        <th class="px-4 py-3 text-left">
                            Judul
                        </th>
                        <th class="px-4 py-3 text-left">
                            Status
                        </th>
                        <th class="px-4 py-3 text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tickets as $ticket)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $loop->iteration + ($tickets->currentPage() - 1) * $tickets->perPage() }}
                            </td>

                            <td class="px-4 py-3 font-semibold">
                                {{ $ticket->ticket_number }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $ticket->instance_name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $ticket->category->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $ticket->title }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $ticket->status }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-blue-600 hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500">
                                Belum ada permohonan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $tickets->links() }}
        </div>
    </div>
</x-app-layout>
