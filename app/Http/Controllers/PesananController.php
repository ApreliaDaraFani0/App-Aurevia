<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Product;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan
     */
    public function index()
    {
        $pesanans = Pesanan::with('product')
            ->latest()
            ->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    /**
     * Form tambah pesanan
     */
    public function create()
    {
        $products = Product::where('stok', '>', 0)->get();

        $last = Pesanan::max('no_pesanan');
        $kode = $last ? $last + 1 : 1001;

        return view('pesanan.create', compact('products', 'kode'));
    }

    /**
     * Simpan pesanan
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_pesanan' => 'required|unique:pesanans,no_pesanan',
            'tanggal' => 'required|date',
            'pelanggan' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:Pending,Process,Completed,Cancelled',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Jika bukan Cancelled maka cek stok
        if ($request->status != 'Cancelled') {

            if ($product->stok < $request->jumlah) {
                return back()
                    ->withInput()
                    ->with('error', 'Stok produk tidak mencukupi.');
            }

            $product->stok -= $request->jumlah;

            if ($product->stok <= 0) {
                $product->stok = 0;
                $product->status = 'Habis';
            } else {
                $product->status = 'Ready';
            }

            $product->save();
        }

        $total = $product->harga * $request->jumlah;

        Pesanan::create([
            'no_pesanan' => $request->no_pesanan,
            'tanggal' => $request->tanggal,
            'pelanggan' => $request->pelanggan,
            'telepon' => $request->telepon,
            'product_id' => $product->id,
            'jumlah' => $request->jumlah,
            'total' => $total,
            'status' => $request->status,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    /**
     * Form edit
     */
    public function edit(Pesanan $pesanan)
    {
        $products = Product::all();

        return view('pesanan.edit', compact('pesanan', 'products'));
    }

    /**
     * Update pesanan
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'no_pesanan' => 'required|unique:pesanans,no_pesanan,' . $pesanan->id,
            'tanggal' => 'required|date',
            'pelanggan' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:Pending,Process,Completed,Cancelled',
        ]);

        $oldProduct = Product::findOrFail($pesanan->product_id);

        // Kembalikan stok lama jika sebelumnya bukan Cancelled
        if ($pesanan->status != 'Cancelled') {

            $oldProduct->stok += $pesanan->jumlah;

            if ($oldProduct->stok > 0) {
                $oldProduct->status = 'Ready';
            }

            $oldProduct->save();
        }

        $newProduct = Product::findOrFail($request->product_id);

        // Jika status baru bukan Cancelled maka kurangi stok
        if ($request->status != 'Cancelled') {

            if ($newProduct->stok < $request->jumlah) {

                return back()
                    ->withInput()
                    ->with('error', 'Stok produk tidak mencukupi.');

            }

            $newProduct->stok -= $request->jumlah;

            if ($newProduct->stok <= 0) {
                $newProduct->stok = 0;
                $newProduct->status = 'Habis';
            } else {
                $newProduct->status = 'Ready';
            }

            $newProduct->save();
        }

        $total = $newProduct->harga * $request->jumlah;

        $pesanan->update([
            'no_pesanan' => $request->no_pesanan,
            'tanggal' => $request->tanggal,
            'pelanggan' => $request->pelanggan,
            'telepon' => $request->telepon,
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
            'total' => $total,
            'status' => $request->status,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Hapus pesanan
     */
    public function destroy(Pesanan $pesanan)
    {
        $product = Product::find($pesanan->product_id);

        // Jika pesanan belum Cancelled maka stok dikembalikan
        if ($product && $pesanan->status != 'Cancelled') {

            $product->stok += $pesanan->jumlah;

            if ($product->stok > 0) {
                $product->status = 'Ready';
            } else {
                $product->status = 'Habis';
            }

            $product->save();
        }

        $pesanan->delete();

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}