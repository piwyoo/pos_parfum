<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - IMAH WANGI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: { dark: '#281510', gold: '#d4af37' } } } } }
    </script>
</head>
<body class="bg-stone-100 text-stone-800 font-sans flex h-screen overflow-hidden">
    <aside class="w-64 bg-white border-r border-stone-200 flex flex-col justify-between p-4 shrink-0">
        <div class="space-y-6">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="w-10 h-10 rounded-xl bg-brand-dark flex items-center justify-center font-serif text-brand-gold font-bold text-xl shadow">IW</div>
                <div>
                    <h1 class="font-serif font-bold text-brand-dark tracking-wide text-base">IMAH WANGI</h1>
                    <p class="text-[11px] text-stone-400">POS System</p>
                </div>
            </div>
            <nav class="space-y-1 text-sm font-medium">
                <a href="<?php echo route('pos.index'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50">🛒 POS Kasir</a>
                <a href="<?php echo route('pos.transactions'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-dark text-brand-gold font-bold shadow">📦 Transaksi</a>
                <a href="<?php echo route('pos.stock'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50">🧪 Stok Bibit</a>
                <a href="<?php echo route('pos.reports'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50">📊 Laporan</a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-6xl mx-auto space-y-6">
            <h2 class="font-serif text-2xl font-bold text-brand-dark">Riwayat Transaksi</h2>
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50 border-b border-stone-200 text-stone-800 uppercase font-bold text-[10px]">
                        <tr>
                            <th class="px-6 py-4">No. Invoice</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Total Bayar</th>
                            <th class="px-6 py-4">Cash</th>
                            <th class="px-6 py-4">Kembalian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <?php if (isset($sales) && count($sales) > 0): ?>
                            <?php foreach ($sales as $sale): ?>
                                <tr class="hover:bg-stone-50">
                                    <td class="px-6 py-4 font-bold text-brand-dark"><?php echo e($sale->invoice_number); ?></td>
                                    <td class="px-6 py-4"><?php echo e($sale->created_at->format('d M Y, H:i')); ?></td>
                                    <td class="px-6 py-4 font-bold text-stone-800">Rp <?php echo number_format($sale->total_price, 0, ',', '.'); ?></td>
                                    <td class="px-6 py-4">Rp <?php echo number_format($sale->cash, 0, ',', '.'); ?></td>
                                    <td class="px-6 py-4">Rp <?php echo number_format($sale->change, 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-8 text-stone-400">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>