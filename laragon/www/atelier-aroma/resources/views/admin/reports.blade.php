@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Laporan Penjualan</h2>

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm mb-6">
    <form action="{{ route('admin.reports') }}" method="GET" class="flex items-end gap-3">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
        </div>
        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">Terapkan</button>
        <a href="{{ route('admin.reports') }}" class="border border-slate-200 text-xs px-3 py-2 rounded-lg hover:bg-slate-50">Reset</a>
    </form>
</div>

<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl border border-purple-100 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Jumlah Transaksi</div>
        <div class="text-2xl font-bold font-serif text-slate-800 mt-1">{{ $totalTransactions }}</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-purple-100 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Total Omset Penjualan</div>
        <div class="text-2xl font-bold font-serif text-slate-800 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="border-b border-slate-100 text-xs text-slate-400">
                <th class="pb-2">No. Transaksi</th>
                <th class="pb-2">Waktu</th>
                <th class="pb-2">Kasir</th>
                <th class="pb-2">Jumlah Item</th>
                <th class="pb-2 text-right">Total</th>
                <th class="pb-2 text-right">Struk</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($sales as $s)
            <tr>
                <td class="py-2.5 font-semibold text-slate-800">#{{ $s->id_transaksi }}</td>
                <td class="py-2.5 text-slate-500">{{ $s->created_at->format('Y-m-d H:i') }}</td>
                <td class="py-2.5 text-slate-500">{{ $s->user->name ?? '-' }}</td>
                <td class="py-2.5 text-slate-500">{{ $s->items->sum('quantity') }} item</td>
                <td class="py-2.5 text-right font-medium">Rp {{ number_format($s->total_amount, 0, ',', '.') }}</td>
                <td class="py-2.5 text-right">
                    <a href="{{ route('pos.receipt', $s->id_transaksi) }}" target="_blank" class="text-xs border px-2 py-1 rounded hover:bg-slate-50">Struk</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-4 text-center text-xs text-slate-400">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection