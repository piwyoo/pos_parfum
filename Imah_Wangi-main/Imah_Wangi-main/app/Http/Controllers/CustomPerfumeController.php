<?php

namespace App\Http\Controllers;

use App\Models\Aroma;
use App\Models\BottleSize;
use Illuminate\Http\Request;

class CustomPerfumeController extends Controller
{
    public function index()
    {
        $aromas = Aroma::whereNotIn('category', ['top', 'middle', 'base'])->get()->groupBy('category');
        $bottleSizes = BottleSize::orderBy('size_ml')->get();

        return view('custom.index', compact('aromas', 'bottleSizes'));
    }

    public function calculatePrice(Request $request)
    {
        $bottleSize = BottleSize::find($request->bottle_size_id);
        if (!$bottleSize) {
            return response()->json(['error' => 'Invalid bottle size'], 400);
        }
        $bibitMl = max(1, min(100, (int) $request->bibit_ml));
        $campuranMl = max(0, min(100, (int) $request->campuran_ml));
        $campuranBayar = max(0, $campuranMl - $bibitMl);
        $price = $bottleSize->base_price + ($bibitMl * 2000) + ($campuranBayar * 1000);

        return response()->json([
            'price' => $price,
            'formatted_price' => 'Rp ' . number_format($price, 0, ',', '.'),
            'campuran_gratis_ml' => min($campuranMl, $bibitMl),
            'campuran_bayar_ml' => $campuranBayar,
            'total_isi_ml' => $bibitMl + $campuranMl,
        ]);
    }
}
