<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">Tambah Pesanan</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-6">

        <div class="bg-white p-6 rounded-xl shadow">

            <h1 class="text-2xl font-bold mb-6">Tambah Data Pesanan</h1>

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
            <form action="{{ route('pesanan.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-2 gap-4">

                    <!-- NO PESANAN -->
                    <div>
                        <label class="block mb-1 font-semibold">No Pesanan</label>
                        <input  type="text" name="no_pesanan" value="{{ $kode }}" readonly class="w-full border rounded-lg p-2 bg-gray-100">
                    </div>

                    <!-- TANGGAL -->
                    <div>
                        <label class="block mb-1 font-semibold">Tanggal</label>
                        <input type="datetime-local" name="tanggal"
                               value="{{ old('tanggal') }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- PELANGGAN -->
                    <div>
                        <label class="block mb-1 font-semibold">Pelanggan</label>
                        <input type="text" name="pelanggan"
                               value="{{ old('pelanggan') }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- TELEPON -->
                    <div>
                        <label class="block mb-1 font-semibold">Telepon</label>
                        <input type="text" name="telepon"
                               value="{{ old('telepon') }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>


                    <!-- PRODUK -->
                    <div>
                        <label class="block mb-1 font-semibold">Produk</label>

                        <select name="product_id"
                                id="product_id"
                                class="w-full border rounded-lg p-2"
                                required>

                            <option value="">-- Pilih Produk --</option>

                            @foreach($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-harga="{{ $product->harga }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>

                                    {{ $product->nama_produk }}
                                    (Stok : {{ $product->stok }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- JUMLAH -->
                    <div>
                        <label class="block mb-1 font-semibold">Jumlah</label>
                        <input type="number" name="jumlah"
                               value="{{ old('jumlah') }}"
                               class="w-full border rounded-lg p-2" required>
                    </div>

                    <!-- TOTAL -->
                    <div>
                        <label class="block mb-1 font-semibold">Total</label>
                        <input type="number" id="total" class="w-full border rounded-lg p-2 bg-gray-100" readonly>
                    </div>

                    <!-- STATUS -->
                    <div>
                        <label class="block mb-1 font-semibold">Status</label>
                        <select name="status" class="w-full border rounded-lg p-2" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Process" {{ old('status') == 'Process' ? 'selected' : '' }}>Process</option>
                            <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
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
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>

    const product = document.getElementById('product_id');
    const jumlah = document.querySelector('input[name="jumlah"]');
    const total = document.getElementById('total');

    function hitungTotal(){

        let harga = 0;

        if(product.selectedIndex > 0){
            harga = parseInt(
                product.options[product.selectedIndex]
                    .dataset.harga
            );
        }

        let qty = parseInt(jumlah.value) || 0;

        total.value = harga * qty;

    }

    product.addEventListener('change', hitungTotal);
    jumlah.addEventListener('input', hitungTotal);

    </script>

</x-app-layout>