<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('pos.index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'cash' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            foreach ($request->cart as $item) {
                $totalPrice += $item['price'] * $item['qty'];
            }

            $sale = Sale::create([
                'invoice_number' => 'TRX-' . time(),
                'total_price' => $totalPrice,
                'cash' => $request->cash,
                'change' => $request->cash - $totalPrice,
                'user_id' => Auth::id() ?? 1,
            ]);

            foreach ($request->cart as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_name' => $item['name'],
                    'type' => $item['type'],
                    'bottle_size' => $item['size'],
                    'ratio' => $item['ratio'],
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                // Jika transaksi Single (ada product_id), potong stok bibit ml
                if (isset($item['product_id']) && $item['product_id']) {
                    $ratioMul = $item['ratio'] === '1:1' ? 0.5 : ($item['ratio'] === '2:1' ? 0.66 : 0.75);
                    $bibitMl = round($item['size'] * $ratioMul);
                    Product::where('id', $item['product_id'])->decrement('stock', $bibitMl * $item['qty']);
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
}