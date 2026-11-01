<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMAH WANGI - POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#281510',
                            gold: '#d4af37',
                            goldHover: '#ffd06d',
                            cream: '#f8f2ea',
                            surface: '#3d1d17'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-cream text-stone-800 min-h-screen flex flex-col font-sans">

    <!-- Header -->
    <header class="bg-brand-dark text-white px-8 py-5 flex justify-between items-center shadow-lg border-b border-brand-gold/20">
        <div>
            <h1 class="text-2xl font-bold tracking-wider text-brand-gold font-serif">IMAH WANGI</h1>
            <p class="text-xs text-stone-300 mt-0.5">Pusat Kasir & Manajemen Stok Parfum</p>
        </div>
        <div class="text-right">
            <span class="text-xs text-stone-400 block">Operator Logged In</span>
            <span class="text-sm font-semibold text-brand-gold">Admin Kasir Online</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Katalog Produk / Bibit -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-brand-dark/10">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-serif text-lg font-bold text-brand-dark">Daftar Bahan & Produk</h2>
                    <span class="text-xs bg-brand-cream text-brand-dark px-3 py-1 rounded-full font-medium">Stok Ready</span>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @forelse($products ?? [] as $product)
                        <div class="border border-stone-200 rounded-xl p-4 hover:border-brand-gold transition cursor-pointer bg-stone-50">
                            <h3 class="font-bold text-sm text-brand-dark">{{ $product->name }}</h3>
                            <p class="text-xs text-stone-500 mt-1">Stok: {{ $product->stock }}</p>
                            <div class="mt-3 flex justify-between items-center">
                                <span class="text-xs font-bold text-brand-dark">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</span>
                                <button class="bg-brand-dark text-brand-gold text-xs px-2.5 py-1 rounded-lg hover:bg-brand-surface">+ Tambah</button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8 text-stone-400 text-sm">
                            Belum ada data produk/bibit terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Transaksi / Kasir -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-brand-dark/10 h-fit space-y-4">
            <h2 class="font-serif text-lg font-bold text-brand-dark border-b border-stone-100 pb-3">Ringkasan Transaksi</h2>
            
            <div class="space-y-3 min-h-[150px]">
                <p class="text-xs text-stone-400 text-center py-10">Keranjang masih kosong</p>
            </div>

            <div class="border-t border-stone-100 pt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-stone-500">Total</span>
                    <span class="font-bold text-brand-dark">Rp 0</span>
                </div>
                <button class="w-full mt-4 bg-brand-gold text-brand-dark font-bold text-sm py-3 rounded-xl hover:bg-brand-goldHover transition shadow-md">
                    Proses Transaksi
                </button>
            </div>
        </div>

    </main>

</body>
</html>