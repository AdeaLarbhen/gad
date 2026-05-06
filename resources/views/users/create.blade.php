<x-app-layout>

<div class="card-box max-w-xl mx-auto">

    <h2 class="text-xl font-bold mb-4">Add New User</h2>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="mb-3">
            <label class="text-sm">Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="text-sm">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="text-sm">Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="text-sm">Role</label>
            <select name="role" class="w-full border p-2 rounded">
                <option value="Staff">Staff</option>
                <option value="Admin">Admin</option>
                <option value="Encoder">Encoder</option>
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-300 rounded">
                Cancel
            </a>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Save User
            </button>
        </div>

    </form>

</div>

</x-app-layout>