<x-app-layout>

<div class="card-box">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">

        <div>
            <h2 class="text-xl font-bold text-gray-800">User Management</h2>
            <p class="text-sm text-gray-500">
                Manage staff access and system users
            </p>
        </div>

        <!-- ADD USER BUTTON (FIXED ROUTE) -->
        <a href="{{ route('users.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg">
            + Add User
        </a>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm border">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border text-left">Name</th>
                    <th class="p-2 border text-left">Email</th>
                    <th class="p-2 border text-left">Role</th>
                    <th class="p-2 border text-left">Status</th>
                    <th class="p-2 border text-center">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr class="hover:bg-gray-50">

                        <td class="p-2 border">
                            {{ $user->name }}
                        </td>

                        <td class="p-2 border">
                            {{ $user->email }}
                        </td>

                        <td class="p-2 border">
                            {{ $user->role ?? 'Staff' }}
                        </td>

                        <td class="p-2 border">
                            @if($user->status)
                                <span class="text-green-600 font-semibold">Active</span>
                            @else
                                <span class="text-red-600 font-semibold">Inactive</span>
                            @endif
                        </td>

                        <td class="p-2 border text-center space-x-2">

                            <!-- EDIT -->
                            <a href="{{ route('users.edit', $user->id) }}"
                               class="text-blue-600 text-xs hover:underline">
                                Edit
                            </a>

                            <!-- TOGGLE STATUS -->
                            <form action="{{ route('users.toggle', $user->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="text-green-600 text-xs hover:underline">
                                    Toggle
                                </button>
                            </form>

                            <!-- DELETE -->
                            <form action="{{ route('users.destroy', $user->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 text-xs hover:underline">
                                    Delete
                                </button>
                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-400">
                            No users found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>