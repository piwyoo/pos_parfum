@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Kategori</h2>

@if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4 text-xs font-semibold">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm mb-6">
    <h3 class="text-base font-bold mb-3">Tambah Kategori Baru</h3>
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Nama Kategori</label>
                <input type="text" name="name" required class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Keterangan</label>
                <input type="text" name="description" class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
            </div>
        </div>
        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">Tambah Kategori</button>
    </form>
</div>

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="border-b border-slate-100 text-xs text-slate-400">
                <th class="pb-2">Nama</th>
                <th class="pb-2">Keterangan</th>
                <th class="pb-2 text-right">Jumlah Produk</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($categories as $c)
            <tr>
                <td class="py-2.5 font-semibold text-slate-800">{{ $c->name }}</td>
                <td class="py-2.5 text-slate-500">{{ $c->description ?? '-' }}</td>
                <td class="py-2.5 text-right font-medium">{{ $c->products_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection