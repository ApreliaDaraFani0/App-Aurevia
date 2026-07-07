<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-8">

            {{-- Header --}}
            <div class="flex justify-between items-center">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Selamat Datang, Administrator!
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Berikut ringkasan data bisnis Aurevia Mille Crepe.
                    </p>
                </div>

                <div class="bg-white shadow rounded-xl px-6 py-3">
                    <span class="text-gray-600">
                        {{ now()->translatedFormat('l, d F Y H:i') }}
                    </span>
                </div>

            </div>

            {{-- Card Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-amber-700 hover:shadow-lg transition duration-300">

                    <h5 class="text-gray-500">
                        Total Produk
                    </h5>

                    <h1 class="text-4xl font-bold text-amber-700 mt-4">
                        {{ $totalProduk }}
                    </h1>

                    <p class="text-amber-700 mt-2">
                        Produk tersedia
                    </p>

                </div>

                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-blue-600 hover:shadow-lg transition duration-300">

                    <h5 class="text-gray-500">
                        Total Pesanan
                    </h5>

                    <h1 class="text-4xl font-bold text-blue-600 mt-4">
                        {{ $totalPesanan }}
                    </h1>

                    <p class="text-blue-600 mt-2">
                        Pesanan masuk
                    </p>

                </div>

                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-green-600 hover:shadow-lg transition duration-300">

                    <h5 class="text-gray-500">
                        Total Pengguna
                    </h5>

                    <h1 class="text-4xl font-bold text-green-600 mt-4">
                        {{ $totalPengguna }}
                    </h1>

                    <p class="text-green-600 mt-2">
                        Admin aktif
                    </p>

                </div>

                <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-red-600 hover:shadow-lg transition duration-300">

                    <h5 class="text-gray-500">
                        Pendapatan
                    </h5>

                    <h2 class="text-3xl font-bold text-red-600 mt-4">
                        Rp{{ number_format($totalPendapatan,0,',','.') }}
                    </h2>

                    <p class="text-red-600 mt-2">
                        Total Penjualan
                    </p>

                </div>

            </div>


            {{-- Bagian Bawah --}}
            <div class="grid lg:grid-cols-2 gap-6">

                {{-- Produk Terlaris --}}
                <div class="bg-white rounded-2xl shadow p-6">

                    <h3 class="font-bold text-lg mb-5">
                        Produk Terlaris
                    </h3>

                    @php
                        $maxTerjual = max($produkTerlaris->max('pesanans_sum_jumlah'),1);
                    @endphp
                    @forelse($produkTerlaris as $produk)

                        @php
                            $terjual = $produk->pesanans_sum_jumlah ?? 0;
                            $persen = ($terjual / $maxTerjual) * 100;   
                             
                        @endphp

                        <div class="mb-5">

                            <div class="flex justify-between mb-2">

                                <span>{{ $produk->nama_produk }}</span>

                                <span>{{ $terjual }} Terjual</span>

                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-3">

                                <div
                                    class="bg-[#6b4f3b] h-3 rounded-full"
                                    style="width:{{ $persen }}%">
                                </div>

                            </div>

                        </div>

                    @empty

                        <p class="text-gray-400">
                            Belum ada data penjualan.
                        </p>

                    @endforelse

                </div>

                {{-- Status Pesanan --}}
                <div class="bg-white rounded-2xl shadow p-6">

                    <h3 class="text-xl font-semibold mb-6">
                        Status Pesanan
                    </h3>

                    <div class="space-y-4">

                        <div class="flex justify-between border-b pb-2">
                            <span class="text-yellow-600 font-semibold">Pending</span>
                            <span>{{ $pending }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="text-blue-600 font-semibold">Process</span>
                            <span>{{ $process }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="text-green-600 font-semibold">Completed</span>
                            <span>{{ $completed }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="text-red-600 font-semibold">Cancelled</span>
                            <span>{{ $cancelled }}</span>
                        </div>

                        <div class="flex justify-between pt-4 text-lg font-bold">
                            <span>Total Pesanan</span>
                            <span>{{ $totalPesanan }}</span>
                        </div>

                    </div>

                </div>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                <script>
                const ctx = document.getElementById('statusChart');

                if(ctx){

                new Chart(ctx,{
                    type:'doughnut',

                    data:{
                        labels:[
                            'Pending',
                            'Process',
                            'Completed',
                            'Cancelled'
                        ],

                        datasets:[{
                            data:[
                                {{ $pending }},
                                {{ $process }},
                                {{ $completed }},
                                {{ $cancelled }}
                            ],

                            backgroundColor:[
                                '#facc15',
                                '#3b82f6',
                                '#22c55e',
                                '#ef4444'
                            ]
                        }]
                    },

                    options:{
                        responsive:true,
                        plugins:{
                            legend:{
                                position:'bottom'
                            }
                        }
                    }
                });

                }
                </script>

            </div>

        </div>
    </div>

</x-app-layout>