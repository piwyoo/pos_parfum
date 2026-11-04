@extends('layouts.app') {{-- atau sesuaikan dengan master layout kamu --}}

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="font-serif font-bold text-2xl text-brand-dark">Inventaris & Stok Bibit</h1>
            <p class="text-xs text-stone-500">Pantau dan isi ulang (restock) volume bibit parfum.</p>
        </div>
        <a href="{{ route('pos.index') }}" class="bg-brand-dark text-brand-gold text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-stone-800 transition">
            + Kasir Baru
        </a>
    </div>

    <!-- Alert Notifikasi Real-time -->
    <div id="alert-container" class="hidden mb-6 p-4 rounded-xl text-xs font-bold transition-all duration-300"></div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
        @php
            // Menyesuaikan penamaan kolom stok (stok / stock)
            $currentStock = $product->stok ?? $product->stock ?? 0;
        @endphp
        <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <span class="bg-brand-dark text-brand-gold text-[10px] font-bold px-2 py-0.5 rounded tracking-wider uppercase">BIBIT PARFUM</span>
                <h3 class="font-bold text-stone-800 text-lg mt-2">{{ $product->name }}</h3>
                
                <div class="bg-stone-50 p-3.5 rounded-xl flex justify-between items-center my-4">
                    <span class="text-xs text-stone-500 font-medium">Sisa Stok ml:</span>
                    <span class="font-bold text-stone-900 text-lg">
                        <!-- Angka Stok Realtime -->
                        <span id="stock-val-{{ $product->id }}">{{ $currentStock }}</span> ml
                    </span>
                </div>
            </div>

            <!-- Form Restock Real-time -->
            <form onsubmit="handleRestock(event, {{ $product->id }})" class="flex gap-2">
                <input type="number" 
                       id="input-vol-{{ $product->id }}" 
                       placeholder="+ Volume ml" 
                       min="1" 
                       required
                       class="w-full px-3 py-2 rounded-xl bg-stone-50 border border-stone-200 text-xs focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                
                <button type="submit" 
                        id="btn-restock-{{ $product->id }}"
                        class="bg-brand-dark text-brand-gold hover:bg-stone-800 font-bold text-xs px-4 py-2 rounded-xl transition cursor-pointer flex-shrink-0">
                    Restock
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>

<script>
async function handleRestock(event, productId) {
    event.preventDefault(); // Mencegah reload halaman

    const inputEl = document.getElementById(`input-vol-${productId}`);
    const stockEl = document.getElementById(`stock-val-${productId}`);
    const btnEl = document.getElementById(`btn-restock-${productId}`);
    const volume = inputEl.value;

    if (!volume || volume <= 0) return;

    // Ubah status tombol loading
    const originalBtnText = btnEl.innerText;
    btnEl.innerText = '...';
    btnEl.disabled = true;

    try {
        const response = await fetch("{{ route('pos.stock.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                volume: volume
            })
        });

        const data = await response.json();

        if (data.success) {
            // Update Angka Stok Real-time!
            stockEl.innerText = data.new_stock;
            
            // Effect Highlight / Animasi Angka
            stockEl.classList.add('text-emerald-600', 'scale-110');
            setTimeout(() => {
                stockEl.classList.remove('text-emerald-600', 'scale-110');
            }, 600);

            // Tampilkan Alert Berhasil
            showAlert(data.message, 'success');

            // Reset Input
            inputEl.value = '';
        } else {
            showAlert('Gagal menambahkan stok.', 'error');
        }
    } catch (error) {
        console.error(error);
        showAlert('Terjadi kesalahan jaringan.', 'error');
    } finally {
        btnEl.innerText = originalBtnText;
        btnEl.disabled = false;
    }
}

function showAlert(message, type) {
    const alertBox = document.getElementById('alert-container');
    alertBox.innerText = message;
    alertBox.classList.remove('hidden', 'bg-emerald-100', 'text-emerald-800', 'bg-red-100', 'text-red-800');
    
    if (type === 'success') {
        alertBox.classList.add('bg-emerald-100', 'text-emerald-800', 'border', 'border-emerald-300');
    } else {
        alertBox.classList.add('bg-red-100', 'text-red-800', 'border', 'border-red-300');
    }

    setTimeout(() => {
        alertBox.classList.add('hidden');
    }, 3000);
}
</script>
@endsection