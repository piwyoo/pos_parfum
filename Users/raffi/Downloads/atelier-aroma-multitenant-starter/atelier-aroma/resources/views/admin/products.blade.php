@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Produk</h2>

@if(session('success'))
    <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4 text-xs font-semibold">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm mb-6">
    <h3 class="text-base font-bold mb-3">Tambah Produk Baru</h3>
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-5 gap-3 mb-4">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Nama Parfum</label>
                <input type="text" name="name" required class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Kategori</label>
                <select name="id_kategori" required class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
                    @foreach($categories as $c)
                        <option value="{{ $c->id_kategori }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Ukuran</label>
                <input type="text" name="size" placeholder="50 ml" required class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Harga (Rp)</label>
                <input type="number" name="price" required class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Stok (botol)</label>
                <input type="number" name="stock" required class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-amber-600">
            </div>
        </div>
        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">Tambah Produk</button>
    </form>
</div>

<div class="bg-white p-5 rounded-xl border border-purple-100 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="border-b border-slate-100 text-xs text-slate-400">
                <th class="pb-2">Nama</th>
                <th class="pb-2">Kategori</th>
                <th class="pb-2">Ukuran</th>
                <th class="pb-2 text-right">Harga</th>
                <th class="pb-2 text-right">Stok</th>
                <th class="pb-2">Status</th>
                <th class="pb-2 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($products as $p)
            <tr>
                <td class="py-2.5 font-semibold text-slate-800">{{ $p->name }}</td>
                <td class="py-2.5 text-slate-500">{{ $p->category->name ?? '-' }}</td>
                <td class="py-2.5 text-slate-500">{{ $p->size }}</td>
                <td class="py-2.5 text-right font-medium">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                <td class="py-2.5 text-right font-medium {{ $p->stock <= 5 ? 'text-red-500 font-bold' : '' }}">{{ $p->stock }}</td>
                <td class="py-2.5">
                    <span class="text-xs px-2 py-0.5 rounded-full border border-slate-200 {{ $p->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-50 text-slate-400' }}">
                        {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="py-2.5 text-right">
                    <form action="{{ route('admin.products.toggle', $p->id_produk) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs border px-2 py-1 rounded hover:bg-slate-50">
                            {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection