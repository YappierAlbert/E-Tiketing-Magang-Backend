<div class="space-y-5">
    <div>
        <label>Nama</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $user->name ?? '') }}"
            class="w-full rounded border">
        @error('name')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email ?? '') }}"
            class="w-full rounded border">
        @error('email')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Role</label>
        <select
            name="role_id"
            class="w-full rounded border">
            @foreach($roles as $role)
                <option
                    value="{{ $role->id }}">
                    @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Phone</label>
        <input
            type="text"
            name="phone"
            value="{{ old('phone', $user->phone ?? '') }}"
            class="w-full rounded border">
    </div>

    <div>
        <label>Password</label>
        <input
            type="password"
            name="password"
            class="w-full rounded border">
    </div>
    <div>
        <label>Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            class="w-full rounded border">
    </div>
    <button
        class="bg-blue-600 text-white px-5 py-2 rounded">
        Simpan
    </button>
</div>
