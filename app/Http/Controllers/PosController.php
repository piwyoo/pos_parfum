<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PosController extends Controller
{
    // 1. Halaman Utama Kasir (POS)
    public function index()
    {
        $products = Product::with('category')->get();$totalColumn = 'total_price';
        if (!Schema::hasColumn('sales', 'total_price')) {
            if (Schema::hasColumn('sales', 'total_amount')) {
                $totalColumn = 'total_amount';
            } elseif (Schema::hasColumn('sales', 'total')) {
                $totalColumn = 'total';
            }
        }

        try {
            $todaySales = Sale::whereDate('created_at', now()->today())->sum($totalColumn);
        } catch (\Exception $e) {$todaySales = 0;
        }

        $stockColumn = Schema::hasColumn('products', 'stock') ? 'stock' : 'stok';

        $totalOrders = Sale::count();
        $totalBibitStock = Product::sum($stockColumn);

        return view('pos.index', compact('products', 'todaySales', 'totalOrders', 'totalBibitStock'));
    }

    // 2. Proses Checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'cash' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            foreach ($request->cart as $item) {$totalPrice += $item['price'] *$item['qty'];
            }

            $saleData = [
                'invoice_number' => 'IW-' . date('Ymd') . '-' . rand(1000, 9999),
                'cash' => $request->cash,
                'change' => $request->cash -$totalPrice,
                'user_id' => Auth::id() ?? 1,
            ];

            if (Schema::hasColumn('sales', 'total_price')) {
                $saleData['total_price'] =$totalPrice;
            } elseif (Schema::hasColumn('sales', 'total_amount')) {
                $saleData['total_amount'] =$totalPrice;
            } else {
                $saleData['total'] =$totalPrice;
            }

            $sale = Sale::create($saleData);

            $stockColumn = Schema::hasColumn('products', 'stock') ? 'stock' : 'stok';$qtyColumn = Schema::hasColumn('sale_items', 'quantity') ? 'quantity' : (Schema::hasColumn('sale_items', 'qty') ? 'qty' : 'jumlah');

            foreach ($request->cart as $item) {$itemData = [
                    'sale_id' => $sale->id,
                    'product_name' => $item['name'],
                    'type' => $item['type'] ?? 'Single',
                    'bottle_size' => $item['size'] ?? 30,
                    'ratio' => $item['ratio'] ?? '1:1', 'price' =>$item['price'],
                    'subtotal' => $item['price'] *$item['qty'],
                ];
                $itemData[$qtyColumn] =$item['qty'];

                SaleItem::create($itemData);

                if (isset($item['product_id']) &&$item['product_id']) {
                    $prod = Product::find($item['product_id']);
                    if ($prod) {
                        $prod->$stockColumn = max(0, ((int)$prod->$stockColumn) - (30 * $item['qty']));$prod->save();
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil disimpan!',
                'invoice' => $sale->invoice_number,
                'sale_id' => $sale->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 3. Halaman Riwayat Transaksi
    public function transactions()
    {
        $sales = Sale::with('items')->latest()->get();
        return view('pos.transactions', compact('sales'));
    }

    // 4. Halaman Stok Bibit
    public function stock()
    {
        $products = Product::with('category')->get();
        return view('pos.stock', compact('products'));
    }

    // 5. Update Stok Bibit (Restock)
    public function updateStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'add_stock'  => 'required|numeric|min:1'
        ]);

        try {
            $product = Product::findOrFail($request->product_id);$stockColumn = Schema::hasColumn('products', 'stock') ? 'stock' : 'stok';

            $product->$stockColumn = ((int) $product->$stockColumn) + ((int) $request->add_stock);$product->save();

            return redirect()->route('pos.stock')->with('success', 'Stok ' . $product->name . ' berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('pos.stock')->with('error', 'Gagal memperbarui stok: ' . $e->getMessage());
        }
    }

    // 6. Halaman Laporan
    public function reports()
    {
        $totalColumn = 'total_price';
        if (!Schema::hasColumn('sales', 'total_price')) {
            if (Schema::hasColumn('sales', 'total_amount')) {
                $totalColumn = 'total_amount';
            } elseif (Schema::hasColumn('sales', 'total')) {
                $totalColumn = 'total';
            }
        }

        try {
            $totalIncome = Sale::sum($totalColumn);
        } catch (\Exception $e) {$totalIncome = 0;
        }

        $qtyColumn = 'quantity';
        if (!Schema::hasColumn('sale_items', 'quantity')) {
            if (Schema::hasColumn('sale_items', 'qty')) {
                $qtyColumn = 'qty';
            } elseif (Schema::hasColumn('sale_items', 'jumlah')) {
                $qtyColumn = 'jumlah';
            }
        }

        try {
            $totalItemsSold = SaleItem::sum($qtyColumn);
        } catch (\Exception $e) {$totalItemsSold = 0;
        }

        $totalTransactions = Sale::count();$recentSales = Sale::latest()->take(5)->get();

        return view('pos.reports', compact('totalIncome', 'totalTransactions', 'totalItemsSold', 'recentSales'));
    }
}