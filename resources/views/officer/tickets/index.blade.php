<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Tugas Saya
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Daftar permohonan yang ditugaskan kepada Anda.
            </p>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <form action="{{ route('officer.tickets.index') }}" method="GET" class="mb-6 rounded-lg bg-white p-4 shadow">
                <div class="flex flex-col gap-4 md:flex-row md:items-end">

                    <div class="w-full md:w-72">
                        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                            Filter Status
                        </label>

                        <select name="status" id="status"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="active" @selected($status === 'active')>
                                Perlu Dikerjakan
                            </option>

                            <option value="" @selected($status === '')>
                                Semua
                            </option>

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

                    <div class="flex gap-2">
                        <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                            Filter
                        </button>

                        <a href="{{ route('officer.tickets.index') }}"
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
                            Judul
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
                            <td class="px-6 py-4 font-medium">
                                {{ $ticket->ticket_number }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->instance_name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->category->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->title }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $ticket->status }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('officer.tickets.show', $ticket) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada tugas yang diberikan.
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
