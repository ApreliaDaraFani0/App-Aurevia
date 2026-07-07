<x-app-layout>

    
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Daftar Pesanan</h2>
    </x-slot>

    <div>

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Daftar Pesanan</h1>

            <a href="{{ route('pesanan.create') }}"
               class="bg-[#6b4f3b] text-white px-5 py-2 rounded-lg shadow hover:bg-[#5a3f2e]">
                + Pesanan Baru
            </a>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-center border-collapse">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">No</th>
                        <th>No Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Telepon</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanans as $i => $p)
                    <tr class="border-t hover:bg-gray-50">

                        <!-- No -->
                        <td class="p-3">{{ $i + 1 }}</td>

                        <!-- No Pesanan -->
                        <td class="font-semibold">{{ $p->no_pesanan }}</td>

                        <!-- Pelanggan -->
                        <td>{{ $p->pelanggan }}</td>

                        <!-- Telepon -->
                        <td>{{ $p->telepon }}</td>

                        <!-- Produk -->
                        <td>{{ $p->product?->nama_produk ?? '-'  }}</td>

                        <!-- Jumlah -->
                        <td>{{ $p->jumlah }}</td>

                        <!-- Total -->
                        <td>Rp {{ number_format($p->total,0,',','.') }}</td>

                        <!-- STATUS BADGE -->
                        <td>
                            @if($p->status == 'Pending')
                                <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                    Pending
                                </span>

                            @elseif($p->status == 'Process')
                                <span class="bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm">
                                    Process
                                </span>

                            @elseif($p->status == 'Completed')
                                <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full text-sm">
                                    Completed
                                </span>

                            @elseif($p->status == 'Cancelled')
                                <span class="bg-red-200 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Cancelled
                                </span>

                            @else
                                <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">
                                    {{ $p->status }}
                                </span>
                            @endif
                        </td>

                        <!-- AKSI -->
                        <td class="flex justify-center gap-2 py-2">

                            <!-- EDIT -->
                            <a href="{{ route('pesanan.edit',$p->id) }}"
                               class="border px-3 py-1 rounded-full hover:bg-gray-100">
                                ✏️
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('pesanan.destroy',$p->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="border border-red-500 text-red-500 px-3 py-1 rounded-full hover:bg-red-100">
                                    🗑️
                                </button>
                            </form>

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="p-5 text-gray-500">
                            Tidak ada data pesanan
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</x-app-layout>