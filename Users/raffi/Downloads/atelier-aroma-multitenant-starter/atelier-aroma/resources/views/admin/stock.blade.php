@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Stok</h2>

@if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4 text-xs font-semibold">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="border-b border-slate-100 text-xs text-slate-400">
                <th class="pb-2">Produk</th>
                <th class="pb-2">Kategori</th>
                <th class="pb-2 text-right">Stok Saat Ini</th>
                <th class="pb-2 text-right">Tambah Stok Masuk</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($products as $p)
            <tr>
                <td class="py-2.5 font-semibold text-slate-800">{{ $p->name }} ({{ $p->size }})</td>
                <td class="py-2.5 text-slate-500">{{ $p->category->name ?? '-' }}</td>
                <td class="py-2.5 text-right font-medium {{ $p->stock <= 5 ? 'text-red-500 font-bold' : '' }}">
                    {{ $p->stock == 0 ? 'Habis' : $p->stock }}
                </td>
                <td class="py-2.5 text-right">
                    <form action="{{ route('admin.stock.add', $p->id_produk) }}" method="POST" class="inline-flex gap-2 justify-end">
                        @csrf
                        <input type="number" name="add_stock" min="1" required placeholder="jumlah" class="w-20 border border-slate-200 rounded px-2 py-1 text-xs focus:outline-none focus:border-amber-600">
                        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs px-3 py-1 rounded transition">Tambah</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection