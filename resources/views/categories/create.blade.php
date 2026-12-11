<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">
            Tambah Kategori
        </h1>
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            @include('categories._form')
        </form>
    </div>
</x-app-layout>
