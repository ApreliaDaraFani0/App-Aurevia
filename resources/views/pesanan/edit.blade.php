<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">Edit Pesanan</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-6">

        <div class="bg-white p-6 rounded-xl shadow">

            <h1 class="text-2xl font-bold mb-6">Edit Data Pesanan</h1>

            <!-- ERROR -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">

                    <!-- NO PESANAN -->
                    <div>
                        <label class="block mb-1 font-semibold">No Pesanan</label>
                        <input type="text" name="no_pesanan"
                               value="{{ old('no_pesanan', $pesanan->no_pesanan) }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- TANGGAL -->
                    <div>
                        <label class="block mb-1 font-semibold">Tanggal</label>
                        <input type="datetime-local" name="tanggal"
                               value="{{ old('tanggal', date('Y-m-d\TH:i', strtotime($pesanan->tanggal))) }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- PELANGGAN -->
                    <div>
                        <label class="block mb-1 font-semibold">Pelanggan</label>
                        <input type="text" name="pelanggan"
                               value="{{ old('pelanggan', $pesanan->pelanggan) }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- TELEPON -->
                    <div>
                        <label class="block mb-1 font-semibold">Telepon</label>
                        <input type="text" name="telepon"
                               value="{{ old('telepon', $pesanan->telepon) }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- PRODUK (INI YANG DIPERBAIKI) -->
                    <div>
                        <label class="block mb-1 font-semibold">Produk</label>

                        <select name="product_id" class="w-full border rounded-lg p-2" required>
                            <option value="">-- Pilih Produk --</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $pesanan->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->nama_produk }} (Stok: {{ $product->stok }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- JUMLAH -->
                    <div>
                        <label class="block mb-1 font-semibold">Jumlah</label>
                        <input type="number" name="jumlah"
                               value="{{ old('jumlah', $pesanan->jumlah) }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- TOTAL -->
                    <div>
                        <label class="block mb-1 font-semibold">Total</label>
                        <input type="number" name="total"
                               value="{{ old('total', $pesanan->total) }}"
                               class="w-full border rounded-lg p-2 bg-gray-100" readonly>
                    </div>

                    <!-- STATUS -->
                    <div>
                        <label class="block mb-1 font-semibold">Status</label>
                        <select name="status" class="w-full border rounded-lg p-2" required>
                            <option value="Pending" {{ $pesanan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Process" {{ $pesanan->status == 'Process' ? 'selected' : '' }}>Process</option>
                            <option value="Completed" {{ $pesanan->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ $pesanan->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="flex justify-end mt-6 gap-2">

                    <a href="{{ route('pesanan.index') }}"
                       class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-5 py-2 bg-[#6b4f3b] text-white rounded-lg hover:bg-[#5a3f2e]">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>