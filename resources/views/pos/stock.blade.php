<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bibit Parfum - IMAH WANGI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#281510',
                            surface: '#3d1d17',
                            gold: '#d4af37',
                            cream: '#f8f2ea'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-stone-100 text-stone-800 font-sans flex h-screen overflow-hidden">

    <!-- LEFT SIDEBAR -->
    <aside class="w-64 bg-white border-r border-stone-200 flex flex-col justify-between p-4 shrink-0 shadow-sm">
        <div class="space-y-6">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="w-10 h-10 rounded-xl bg-brand-dark flex items-center justify-center font-serif text-brand-gold font-bold text-xl shadow">IW</div>
                <div>
                    <h1 class="font-serif font-bold text-brand-dark tracking-wide text-base leading-tight">IMAH WANGI</h1>
                    <p class="text-[11px] text-stone-400">POS System</p>
                </div>
            </div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="<?php echo route('pos.index'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>🛒 POS Kasir</span>
                </a>
                <a href="<?php echo route('pos.transactions'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>📦 Transaksi</span>
                </a>
                <a href="<?php echo route('pos.stock'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-dark text-brand-gold font-bold shadow">
                    <span>🧪 Stok Bibit</span>
                </a>
                <a href="<?php echo route('pos.reports'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>📊 Laporan</span>
                </a>
            </nav>
        </div>

        <div class="bg-brand-cream/60 border border-brand-gold/20 rounded-2xl p-4 text-center">
            <p class="text-xs font-bold text-brand-dark">Admin Kasir Online</p>
            <p class="text-[10px] text-stone-500">Imah Wangi Main Store</p>
        </div>
    </aside>

    <!-- RIGHT CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="bg-white border-b border-stone-200 px-8 py-4 flex justify-between items-center shrink-0">
            <div>
                <h2 class="font-serif font-bold text-xl text-brand-dark">Inventaris & Stok Bibit</h2>
                <p class="text-xs text-stone-400">Pantau dan isi ulang (restock) volume bibit parfum.</p>
            </div>
            <a href="<?php echo route('pos.index'); ?>" class="bg-brand-dark text-brand-gold font-bold text-xs px-4 py-2.5 rounded-xl hover:bg-brand-surface transition shadow">
                + Kasir Baru
            </a>
        </header>

        <main class="flex-1 p-8 overflow-y-auto space-y-4">
            
            <?php if (session('success')): ?>
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-xs font-bold">
                    ✅ <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-xl text-xs font-bold">
                    ⚠️ <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php if (isset($products) && count($products) > 0): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex flex-col justify-between space-y-4">
                            <div>
                                <span class="text-[9px] font-bold uppercase tracking-wider text-brand-gold bg-brand-dark px-2 py-0.5 rounded">
                                    <?php echo e($product->category->name ?? 'Bibit Parfum'); ?>
                                </span>
                                <h3 class="font-bold text-sm text-stone-800 mt-2"><?php echo e($product->name); ?></h3>
                                <div class="flex justify-between items-center mt-3 bg-stone-50 p-3 rounded-xl border border-stone-100">
                                    <span class="text-xs text-stone-500">Sisa Stok ml:</span>
                                    <span class="text-sm font-bold text-brand-dark"><?php echo e($product->stock ?? $product->stok ?? 0); ?> ml</span>
                                </div>
                            </div>

                            <form action="<?php echo route('pos.stock.update'); ?>" method="POST" class="flex items-center gap-2 pt-2 border-t border-stone-100">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
                                <input type="number" name="add_stock" placeholder="+ Volume ml" class="w-full px-3 py-2 border border-stone-200 rounded-xl text-xs focus:outline-none focus:border-brand-gold" min="1" required>
                                <button type="submit" class="bg-brand-dark text-brand-gold px-4 py-2 rounded-xl text-xs font-bold hover:bg-brand-surface transition shrink-0 cursor-pointer">
                                    Restock
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-stone-400 text-xs">Belum ada data produk bibit.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

</body>
</html>