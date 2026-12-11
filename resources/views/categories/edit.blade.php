<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">
            Edit Kategori
        </h1>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</x-app-layout>
