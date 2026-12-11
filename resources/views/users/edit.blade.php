<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-6">
            Edit User
        </h2>
        <form
            action="{{ route('users.update',$user) }}"
            method="POST">
            @csrf
            @method('PUT')
            @include('users._form')
        </form>
    </div>
</x-app-layout>
