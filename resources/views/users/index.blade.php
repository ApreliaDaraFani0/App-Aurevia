<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            @if(session('success'))
                <div class="mb-5 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-lg bg-red-100 border border-red-300 text-red-700 px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Header -->
            <div class="flex justify-between items-center mb-6">

                <h1 class="text-4xl font-bold">
                    Daftar Pengguna
                </h1>

                <a href="{{ route('users.create') }}"
                   class="bg-[#6b4f3b] text-white px-6 py-3 rounded-xl shadow hover:bg-[#5a4030] transition">

                    + Tambah User

                </a>

            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <table class="w-full text-center border-collapse">

                    <thead class="bg-gray-200">

                        <tr>

                            <th class="p-4">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $key => $user)

                        <tr class="border-t hover:bg-gray-50">

                            <!-- No -->
                            <td class="p-4">
                                {{ $users->firstItem() + $key }}
                            </td>

                            <!-- Nama -->
                            <td class="font-semibold">
                                {{ $user->name }}
                            </td>

                            <!-- Email -->
                            <td>
                                {{ $user->email }}
                            </td>

                            <!-- Role -->
                            <td>

                                @if($user->role == 'admin')

                                    <span class="bg-red-500 text-white px-4 py-1 rounded-full text-sm">
                                        Admin
                                    </span>

                                @else

                                    <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm">
                                        User
                                    </span>

                                @endif

                            </td>

                            <!-- Aksi -->
                            <td class="py-3">

                                <div class="flex justify-center gap-2">

                                    <!-- Edit -->
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="border px-3 py-2 rounded-full hover:bg-gray-100 transition">

                                        ✏️

                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus user ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="border border-red-500 text-red-500 px-3 py-2 rounded-full hover:bg-red-100 transition">

                                            🗑️

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="py-8 text-gray-500">

                                Belum ada data user.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</x-app-layout>