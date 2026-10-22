<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RacikController
{
    // Mengambil data bibit dan botol dari database POS
    public function getBahan()
    {
        // Sesuaikan nama tabel dengan database POS kamu (misal: products / ingredients)
        $bibit = DB::table('products')->where('category', 'bibit')->get();
        $botol = DB::table('products')->where('category', 'botol')->get();

        return response()->json([
            'bibit' => $bibit,
            'botol' => $botol
        ]);
    }

    // Memproses transaksi dan mengurangi stok
    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->items as $item) {
                // Potong stok di database POS
                DB::table('products')
                    ->where('id', $item['product_id'])
                    ->decrement('stock', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Pesanan berhasil dibuat & stok berhasil dipotong!'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}