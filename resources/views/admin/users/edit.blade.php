<x-app-layout>
    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-sm border">
        <h1 class="text-xl font-bold text-gray-800 mb-4">Edit User: {{ $user->name }}</h1>
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border-gray-300 rounded-md text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border-gray-300 rounded-md text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" required class="w-full border-gray-300 rounded-md text-sm">
                    <option value="karyawan" @selected($user->role === 'karyawan')>Karyawan</option>
                    <option value="ga" @selected($user->role === 'ga')>Tim GA (Sarana & Prasarana)</option>
                    <option value="admin" @selected($user->role === 'admin')>Admin IT</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="w-full border-gray-300 rounded-md text-sm">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Batal</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Perbarui</button>
            </div>
        </form>
    </div>
</x-app-layout>
