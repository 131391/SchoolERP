<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ucfirst($role) }} Users
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800">Create {{ ucfirst($role) }}</h3>
                <form method="POST" action="{{ route('admin.users.store', ['role' => $role]) }}" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <input name="name" placeholder="Name" class="rounded-lg border-gray-300" required />
                    <input type="email" name="email" placeholder="Email" class="rounded-lg border-gray-300" required />
                    <input name="phone" placeholder="Phone" class="rounded-lg border-gray-300" />
                    <input type="password" name="password" placeholder="Password" class="rounded-lg border-gray-300" required />
                    <div class="md:col-span-2">
                        <button class="inline-flex px-4 py-2 bg-indigo-600 text-white rounded-lg">Create</button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800">Existing {{ ucfirst($role) }} Users</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2 pr-4">Name</th>
                                <th class="py-2 pr-4">Email</th>
                                <th class="py-2 pr-4">School</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2 pr-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $user->name }}</td>
                                    <td class="py-2 pr-4">{{ $user->email }}</td>
                                    <td class="py-2 pr-4">{{ $user->school_id ?? 'N/A' }}</td>
                                    <td class="py-2 pr-4">{{ $user->status ? 'Active' : 'Inactive' }}</td>
                                    <td class="py-2 pr-4">
                                        <form method="POST" action="{{ route('admin.users.destroy', ['role' => $role, 'user' => $user]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-rose-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-gray-500">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
