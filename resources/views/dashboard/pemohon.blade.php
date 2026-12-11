<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Selamat Datang
                </h1>

                <p class="text-gray-600">
                    Dashboard {{ $role }}
                </p>
            </div>

            @if ($role === 'Pemohon')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="bg-white rounded-lg shadow p-6">
                        <p class="text-sm text-gray-500">
                            Total Permohonan
                        </p>

                        <p class="mt-2 text-3xl font-bold">
                            {{ $totalTickets }}
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <p class="text-sm text-gray-500">
                            In Progress
                        </p>

                        <p class="mt-2 text-3xl font-bold">
                            {{ $inProgress }}
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <p class="text-sm text-gray-500">
                            Selesai
                        </p>

                        <p class="mt-2 text-3xl font-bold">
                            {{ $completed }}
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <p class="text-sm text-gray-500">
                            Ditolak
                        </p>

                        <p class="mt-2 text-3xl font-bold">
                            {{ $rejected }}
                        </p>
                    </div>

                </div>
            @endif

        </div>
    </div>

</x-app-layout>
