<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Edit Produk</h2>
    </x-slot>

    <div class="p-6 bg-[#f5efe6] min-h-screen flex justify-center">

        <div class="bg-white p-8 rounded-xl shadow w-full max-w-xl">

            <h1 class="text-2xl font-bold mb-6 text-center">Edit Produk</h1>

            <form action="{{ route('produk.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Produk -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk"
                        value="{{ $product->nama_produk }}"
                        class="w-full border rounded-lg p-2">
                </div>

                <!-- Kategori -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Kategori</label>
                    <select name="kategori" class="w-full border rounded-lg p-2">
                        <option {{ $product->kategori == 'Premium' ? 'selected' : '' }}>Premium</option>
                        <option {{ $product->kategori == 'Signature' ? 'selected' : '' }}>Signature</option>
                        <option {{ $product->kategori == 'Special' ? 'selected' : '' }}>Special</option>
                    </select>
                </div>

                <!-- Harga -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Harga</label>
                    <input type="number" name="harga"
                        value="{{ $product->harga }}"
                        class="w-full border rounded-lg p-2">
                </div>

                <!-- Stok -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Stok</label>
                    <input type="number" name="stok"
                        value="{{ $product->stok }}"
                        class="w-full border rounded-lg p-2">
                </div>

                <!-- Status -->
                <div class="mb-6">
                    <label class="block mb-1 font-semibold">Status</label>
                    <select name="status" class="w-full border rounded-lg p-2">
                        <option {{ $product->status == 'Ready' ? 'selected' : '' }}>Ready</option>
                        <option {{ $product->status == 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                <!-- Tombol -->
                <div class="flex justify-between">
                    <a href="{{ route('produk.index') }}"
                       class="bg-gray-400 text-white px-4 py-2 rounded-lg">
                        Kembali
                    </a>

                    <button type="submit"
                        class="bg-[#6b4f3b] text-white px-6 py-2 rounded-lg hover:bg-[#5a3f2e]">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>