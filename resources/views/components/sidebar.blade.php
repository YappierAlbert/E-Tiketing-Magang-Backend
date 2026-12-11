@php
    $role = auth()->user()->role->name;
@endphp

<aside class="w-64 min-h-screen bg-white border-r">
    <div class="p-5 border-b">
        <h2 class="text-xl font-bold">
            E-Ticketing
        </h2>
    </div>
    <nav class="mt-5">
        <a href="{{ route('dashboard') }}" class="block px-5 py-3 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : '' }}">
            Dashboard
        </a>
        @if ($role == 'Super Admin')
            <a href="{{ route('users.index') }}" class="block px-5 py-3 {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                User
            </a>
            <a href="{{ route('categories.index') }}" class="block px-5 py-3 {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white' : '' }}">
                Kategori
            </a>
        @endif
        @if ($role == 'Helpdesk')
            <a href="{{ route('helpdesk.tickets.index') }}" class="block px-5 py-3 {{ request()->routeIs('helpdesk.tickets.*') ? 'bg-blue-600 text-white' : '' }}">
                Assign Ticket
            </a>
        @endif
        @if ($role == 'Petugas')
            <a href="{{ route('officer.tickets.index') }}" class="block px-5 py-3 {{ request()->routeIs('officer.tickets.*') ? 'bg-blue-600 text-white' : '' }}">
                Ticket Saya
            </a>
        @endif

        @if ($role == 'Pemohon')
            <a href="{{ route('tickets.index') }}" class="block px-5 py-3 {{ request()->routeIs('tickets.*') ? 'bg-blue-600 text-white' : '' }}">
                Permohonan
            </a>
        @endif
    </nav>
</aside>
