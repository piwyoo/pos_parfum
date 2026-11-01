<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - IMAH WANGI</title>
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
                <a href="<?php echo route('pos.stock'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>🧪 Stok Bibit</span>
                </a>
                <a href="<?php echo route('pos.reports'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-dark text-brand-gold font-bold shadow">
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
                <h2 class="font-serif font-bold text-xl text-brand-dark">Laporan Ringkasan Penjualan</h2>
                <p class="text-xs text-stone-400">Statistik performa penjualan dan akumulasi omzet Imah Wangi.</p>
            </div>
            <a href="<?php echo route('pos.index'); ?>" class="bg-brand-dark text-brand-gold font-bold text-xs px-4 py-2.5 rounded-xl hover:bg-brand-surface transition shadow">
                + Kasir Baru
            </a>
        </header>

        <main class="flex-1 p-8 overflow-y-auto space-y-6">
            <!-- CARDS SUMMARY -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-400 font-semibold">Total Pendapatan</p>
                        <p class="text-2xl font-bold text-brand-dark mt-1">Rp <?php echo number_format($totalIncome ?? 0, 0, ',', '.'); ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">💰</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-400 font-semibold">Total Transaksi</p>
                        <p class="text-2xl font-bold text-stone-800 mt-1"><?php echo e($totalTransactions ?? 0); ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">📄</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-400 font-semibold">Produk Terjual</p>
                        <p class="text-2xl font-bold text-stone-800 mt-1"><?php echo e($totalItemsSold ?? 0); ?> item</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">🛍️</div>
                </div>
            </div>

            <!-- PENJUALAN TERAKHIR -->
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 space-y-4">
                <h3 class="font-serif font-bold text-base text-brand-dark">5 Transaksi Terakhir</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-stone-600">
                        <thead class="bg-stone-50 border-b border-stone-200 text-stone-800 uppercase font-bold text-[10px]">
                            <tr>
                                <th class="px-4 py-3">No Invoice</th>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Total Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php if (isset($recentSales) && count($recentSales) > 0): ?>
                                <?php foreach ($recentSales as $sale): ?>
                                    <tr class="hover:bg-stone-50">
                                        <td class="px-4 py-3 font-bold text-brand-dark"><?php echo e($sale->invoice_number); ?></td>
                                        <td class="px-4 py-3 text-stone-500"><?php echo e($sale->created_at->format('d M Y, H:i')); ?></td>
                                        <td class="px-4 py-3 font-bold text-stone-800">
                                            Rp <?php echo number_format($sale->total_price ?? $sale->total_amount ?? $sale->total ?? 0, 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-stone-400">Belum ada data transaksi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>