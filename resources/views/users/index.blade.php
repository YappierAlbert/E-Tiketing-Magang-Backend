<x-app-layout>
    <div class="p-6">
        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">
                Data User
            </h1>
            <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                Tambah User
            </a>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <form action="{{ route('users.index') }}" method="GET" class="mb-6 flex gap-2">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari user berdasarkan nama..."
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                    Cari
                </button>

                @if ($search)
                    <a href="{{ route('users.index') }}"
                        class="rounded-lg bg-gray-200 px-5 py-2 text-gray-700 hover:bg-gray-300">
                        Reset
                    </a>
                @endif
            </form>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.
                            Telp</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">
                                {{ $user->name }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                                {{ $user->email }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                                {{ $user->role->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                                {{ $user->phone ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-center whitespace-nowrap">
                                <a href="{{ route('users.edit', $user) }}"
                                    class="text-indigo-600 hover:text-indigo-900 font-medium mr-2">Edit</a>

                                @if (auth()->id() != $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                Tidak ada data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
