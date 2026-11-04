@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Dashboard</h2>

<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl border border-purple-100 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Penjualan Hari Ini</div>
        <div class="text-2xl font-bold font-serif text-slate-800 mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-purple-100 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Transaksi Hari Ini</div>
        <div class="text-2xl font-bold font-serif text-slate-800 mt-1">{{ $todayTransactions }}</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-purple-100 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Produk Aktif</div>
        <div class="text-2xl font-bold font-serif text-slate-800 mt-1">{{ $activeProductsCount }}</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-purple-100 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Total Seluruh Penjualan</div>
        <div class="text-2xl font-bold font-serif text-slate-800 mt-1">Rp {{ number_format($totalRevenueAll, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm">
    <h3 class="text-base font-bold text-slate-800 mb-3">Stok Menipis (5 botol atau kurang)</h3>
    @if($lowStockProducts->count() > 0)
        <table class="w-full text-sm text-left">
            <tbody class="divide-y divide-slate-100">
                @foreach($lowStockProducts as $p)
                <tr>
                    <td class="py-2.5 text-slate-800 font-medium">{{ $p->name }} ({{ $p->size }})</td>
                    <td class="py-2.5 text-right font-semibold text-red-500">
                        {{ $p->stock == 0 ? 'Habis' : $p->stock . ' botol' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-xs text-slate-400">Semua stok aman.</p>
    @endif
</div>
@endsection