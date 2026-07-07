<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Daftar Produk</h2>
    </x-slot>

    <div>

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Daftar Produk</h1>

            <a href="{{ route('produk.create') }}"
               class="bg-[#6b4f3b] text-white px-5 py-2 rounded-lg shadow hover:bg-[#5a3f2e]">
                + Produk Baru
            </a>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-center border-collapse">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $i => $p)
                    <tr class="border-t hover:bg-gray-50">

                        <!-- No -->
                        <td class="p-3">{{ $i+1 }}</td>

                        <!-- Nama -->
                        <td class="font-semibold">{{ $p->nama_produk }}</td>

                        <!-- Kategori Badge -->
                        <td>
                            @if($p->kategori == 'Premium')
                                <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                    Premium
                                </span>
                            @elseif($p->kategori == 'Signature')
                                <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm">
                                    Signature
                                </span>
                            @elseif($p->kategori == 'Special')
                                <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full text-sm">
                                    Special
                                </span>
                            @endif
                        </td>

                        <!-- Harga -->
                        <td>Rp {{ number_format($p->harga,0,',','.') }}</td>

                        <!-- Stok -->
                        <td>{{ $p->stok }} Pcs</td>

                        <!-- Status -->
                        <td>
                            @if($p->status == 'Ready')
                                <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    Ready
                                </span>
                            @elseif($p->status == 'Habis')
                                <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td class="flex justify-center gap-2 py-2">

                            <!-- Edit -->
                            <a href="{{ route('produk.edit',$p->id) }}"
                               class="border px-3 py-1 rounded-full hover:bg-gray-100">
                                ✏️
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('produk.destroy',$p->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="border border-red-500 text-red-500 px-3 py-1 rounded-full hover:bg-red-100">
                                    🗑️
                                </button>
                            </form>

                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>