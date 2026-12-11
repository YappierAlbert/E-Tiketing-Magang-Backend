<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-6">
            Tambah User
        </h2>

        <form action="{{ route('users.store') }}"
              method="POST">
            @csrf

            @include('users._form')
        </form>
    </div>
    </x-app-layout>
