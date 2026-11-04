<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class PosController extends Controller
{
    /**
     * Halaman POS Kasir Utama
     */
    public function index()
    {
        // Ambil semua produk
        $products = Product::all();

        // Total sisa stok bibit
        $totalStock = $products->sum(function ($product) {
            return (float) ($product->stok ?? $product->stock ?? 0);
        });

        // Penjualan & Order hari ini
        $todaySales = DB::table('transactions')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');

        $totalOrders = DB::table('transactions')
            ->whereDate('created_at', Carbon::today())
            ->count();

        return view('pos.index', compact('products', 'totalStock', 'todaySales', 'totalOrders'));
    }

    /**
     * Process Checkout (Potong Stok & Simpan Transaksi)
     */
    public function checkout(Request $request)
    {
        $cart = $request->input('cart');
        $cash = (float) $request->input('cash');

        if (empty($cart) || !is_array($cart)) {
            return response()->json(['status' => 'error', 'message' => 'Keranjang belanja kosong!'], 422);
        }

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            foreach ($cart as $item) {
                $totalPrice += (float)$item['price'] * (int)$item['qty'];
            }

            if ($cash < $totalPrice) {
                return response()->json(['status' => 'error', 'message' => 'Uang tunai kurang!'], 422);
            }

            $change = $cash - $totalPrice;
            $invoice = 'INV-' . date('YmdHis') . '-' . rand(100, 999);

            // 1. Simpan Header Transaksi
            $transactionId = DB::table('transactions')->insertGetId([
                'invoice'     => $invoice,
                'total_price' => $totalPrice,
                'cash'        => $cash,
                'change'      => $change,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);

            // Deteksi nama kolom primary key & stok
            $columns = Schema::getColumnListing('products');
            $primaryKey = in_array('id_product', $columns) ? 'id_product' : (in_array('product_id', $columns) ? 'product_id' : 'id');
            $stockColumn = in_array('stok', $columns) ? 'stok' : 'stock';
            $nameColumn  = in_array('nama_produk', $columns) ? 'nama_produk' : (in_array('name', $columns) ? 'name' : 'nama');

            // 2. Loop Detail & Potong Stok
            foreach ($cart as $item) {
                $pId = $item['product_id'] ?? null;
                $pName = $item['name'] ?? null;
                $qty = (int) $item['qty'];

                DB::table('transaction_details')->insert([
                    'transaction_id' => $transactionId,
                    'product_id'     => (string) $pId,
                    'product_name'   => $pName,
                    'price'          => $item['price'],
                    'qty'            => $qty,
                    'subtotal'       => (float)$item['price'] * $qty,
                    'created_at'     => Carbon::now(),
                    'updated_at'     => Carbon::now(),
                ]);

                // Pemotongan Stok Menggunakan Query Builder Langsung (Aman & Stabil)
                if ($pId) {
                    DB::table('products')
                        ->where($primaryKey, $pId)
                        ->decrement($stockColumn, $qty);
                } else if ($pName) {
                    DB::table('products')
                        ->where($nameColumn, $pName)
                        ->decrement($stockColumn, $qty);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Transaksi berhasil diproses!',
                'invoice' => $invoice
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal checkout: ' . $e->getMessage()
            ], 500);
        }
    }

    public function transactions()
    {
        $transactions = DB::table('transactions')->orderBy('created_at', 'desc')->get();
        return view('pos.transactions', compact('transactions'));
    }

    public function stock()
    {
        $products = Product::all();
        return view('pos.stock', compact('products'));
    }

  /**
 * Update Stok Bibit via AJAX / Form Restock
 */
/**
 * Update Stok Bibit via AJAX (Mendukung Dynamic Primary Key)
 */
public function updateStock(Request $request)
{
    try {
        $productId = $request->input('product_id');
        $volume = (float) ($request->input('volume') ?? $request->input('add_stock'));

        if (!$volume || $volume <= 0 || !$productId) {
            return response()->json(['success' => false, 'message' => 'Input volume stok tidak valid!'], 422);
        }

        // 1. Deteksi dinamis kolom primary key di tabel products
        $columns = Schema::getColumnListing('products');
        $possibleKeys = ['id_product', 'product_id', 'id_produk', 'kode_produk', 'id'];
        $primaryKey = null;

        foreach ($possibleKeys as $key) {
            if (in_array($key, $columns)) {
                $primaryKey = $key;
                break;
            }
        }
        if (!$primaryKey) {
            $primaryKey = $columns[0] ?? 'id';
        }

        // 2. Deteksi nama kolom stok
        $stockColumn = in_array('stok', $columns) ? 'stok' : 'stock';

        // 3. Tambahkan stok produk menggunakan Query Builder aman (Bebas error SQL column not found)
        $affected = DB::table('products')
            ->where($primaryKey, $productId)
            ->increment($stockColumn, $volume);

        if ($affected) {
            $product = DB::table('products')->where($primaryKey, $productId)->first();
            $productName = $product->name ?? $product->nama_produk ?? $product->nama ?? 'Produk';
            $newStock = $product->$stockColumn ?? 0;

            return response()->json([
                'success'   => true,
                'message'   => 'Stok ' . $productName . ' berhasil ditambahkan ' . $volume . ' ml!',
                'new_stock' => $newStock
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Data produk tidak ditemukan di database.'], 404);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
    }
}
    public function reports()
    {
        $dailyReports = DB::table('transactions')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(id) as total_orders'), DB::raw('SUM(total_price) as total_sales'))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('pos.reports', compact('dailyReports'));
    }
}