<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar Permohonan
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Daftar seluruh permohonan yang masuk.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <form action="{{ route('helpdesk.tickets.index') }}" method="GET"
                class="mb-6 rounded-lg bg-white p-4 shadow">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select name="status" id="status"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Status</option>

                            <option value="{{ \App\Models\Ticket::STATUS_IN_PROGRESS }}" @selected($status === \App\Models\Ticket::STATUS_IN_PROGRESS)>
                                In Progress
                            </option>

                            <option value="{{ \App\Models\Ticket::STATUS_COMPLETED }}" @selected($status === \App\Models\Ticket::STATUS_COMPLETED)>
                                Completed
                            </option>

                            <option value="{{ \App\Models\Ticket::STATUS_REJECTED }}" @selected($status === \App\Models\Ticket::STATUS_REJECTED)>
                                Rejected
                            </option>
                        </select>
                    </div>
                    <div>
                        <label for="assigned_to" class="mb-1 block text-sm font-medium text-gray-700">
                            Petugas
                        </label>

                        <select name="assigned_to" id="assigned_to"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Petugas</option>

                            @foreach ($officers as $officer)
                                <option value="{{ $officer->id }}" @selected((string) $assignedTo === (string) $officer->id)>
                                    {{ $officer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                            Filter
                        </button>

                        <a href="{{ route('helpdesk.tickets.index') }}"
                            class="rounded-lg bg-gray-200 px-5 py-2 text-gray-700 hover:bg-gray-300">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Ticket
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Instansi
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Kategori
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Pemohon
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Petugas
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Status
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td class="px-6 py-4">
                                <span class="font-medium">
                                    {{ $ticket->ticket_number }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->instance_name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->category->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->user->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->assignedOfficer?->name ?? 'Belum ditugaskan' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->status }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('helpdesk.tickets.show', $ticket) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    Detail
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ticket->user->phone) }}?text={{ urlencode(
                                    $ticket->status === \App\Models\Ticket::STATUS_COMPLETED
                                        ? 'Halo, kami dari Helpdesk DISKOMINFO Sidoarjo. Dokumen dengan nomor tiket ' . $ticket->ticket_number . ' telah selesai diproses. Silahkan untuk mengakses halaman E-Tiketing untuk melakukan download terhadap permohonan'
                                        : 'Halo, kami dari Helpdesk DISKOMINFO Sidoarjo. Saat ini dokumen dengan nomor tiket ' .
                                            $ticket->ticket_number .
                                            ' berstatus: ' .
                                            $ticket->status .
                                            '.',
                                ) }}"
                                    target="_blank" title="Hubungi Pemohon melalui WhatsApp"
                                    class="inline-flex items-center justify-center rounded-lg bg-green-500 p-2 text-white hover:bg-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.611-.916-2.206-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.075-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                        <path
                                            d="M20.52 3.449A11.82 11.82 0 0 0 12.05 0C5.43 0 .05 5.37.05 11.99c0 2.11.55 4.17 1.6 5.98L.03 24l6.18-1.62a11.95 11.95 0 0 0 5.84 1.49h.01c6.62 0 12-5.37 12-11.99 0-3.2-1.25-6.2-3.54-8.43zM12.06 21.85h-.01a9.84 9.84 0 0 1-5.02-1.37l-.36-.21-3.67.96.98-3.58-.23-.37a9.86 9.86 0 1 1 8.31 4.57z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                Belum ada permohonan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $tickets->links() }}
        </div>
    </div>
</x-app-layout>
