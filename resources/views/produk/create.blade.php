<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Tambah Produk</h2>
    </x-slot>

    <div class="p-6 flex justify-center">

        <div class="bg-white w-full max-w-2xl rounded-xl shadow p-8">

            <h1 class="text-2xl font-bold mb-6 text-center">
                Form Tambah Produk
            </h1>

            <form action="{{ route('produk.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nama Produk -->
                <div>
                    <label class="block mb-1 font-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#6b4f3b]"
                           placeholder="Masukkan nama produk">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block mb-1 font-semibold">Kategori</label>
                    <select name="kategori"
                            class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#6b4f3b]">

                        <option value="">Pilih Kategori</option>
                        <option value="Premium">Premium</option>
                        <option value="Signature">Signature</option>
                        <option value="Special">Special</option>

                    </select>
                </div>

                <!-- Harga -->
                <div>
                    <label class="block mb-1 font-semibold">Harga</label>
                    <input type="number" name="harga"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#6b4f3b]"
                           placeholder="Masukkan harga">
                </div>

                <!-- Stok -->
                <div>
                    <label class="block mb-1 font-semibold">Stok</label>
                    <input type="number" name="stok"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#6b4f3b]"
                           placeholder="Masukkan stok">
                </div>

                <!-- Status -->
                <div>
                    <label class="block mb-1 font-semibold">Status</label>
                    <select name="status"
                            class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#6b4f3b]">

                        <option value="Ready">Ready</option>
                        <option value="Habis">Habis</option>

                    </select>
                </div>

                <!-- Button -->
                <div class="flex justify-between pt-4">

                    <a href="{{ route('produk.index') }}"
                       class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:opacity-80">
                        Kembali
                    </a>

                    <button type="submit"
                            class="bg-[#6b4f3b] text-white px-6 py-2 rounded-lg hover:bg-[#5a3f2e]">
                        Simpan Produk
                    </button>

                </div>

            </form>

        </div>
    </div>
</x-app-layout>