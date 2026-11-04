<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - IMAH WANGI</title>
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
                <a href="{{ route('pos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>🛒 POS Kasir</span>
                </a>
                <a href="{{ route('pos.transactions') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-dark text-brand-gold font-bold shadow">
                    <span>📦 Transaksi</span>
                </a>
                <a href="{{ route('pos.stock') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>🧪 Stok Bibit</span>
                </a>
                <a href="{{ route('pos.reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>📊 Laporan</span>
                </a>
            </nav>
        </div>

        <div class="bg-brand-cream/60 border border-brand-gold/20 rounded-2xl p-4 text-center">
            <p class="text-xs font-bold text-brand-dark">Admin Kasir Online</p>
            <p class="text-[10px] text-stone-500">Imah Wangi Main Store</p>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="bg-white border-b border-stone-200 px-8 py-4 flex justify-between items-center shrink-0">
            <div>
                <h2 class="font-serif font-bold text-xl text-brand-dark">Riwayat Transaksi Real-Time</h2>
                <p class="text-xs text-stone-400">Daftar seluruh pesanan dan pembayaran yang telah selesai.</p>
            </div>
            <a href="{{ route('pos.index') }}" class="bg-brand-dark text-brand-gold font-bold text-xs px-4 py-2.5 rounded-xl hover:bg-brand-surface transition shadow">
                + Kasir Baru
            </a>
        </header>

        <main class="flex-1 p-8 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-200 text-stone-400 text-[11px] uppercase tracking-wider">
                            <th class="p-4">No. Invoice</th>
                            <th class="p-4">Waktu (Tanggal & Jam)</th>
                            <th class="p-4">Total Belanja</th>
                            <th class="p-4">Uang Tunai</th>
                            <th class="p-4">Kembalian</th>
                            <th class="p-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-xs text-stone-700">
                        @if (isset($transactions) && count($transactions) > 0)
                            @foreach ($transactions as $item)
                                <tr class="hover:bg-stone-50/60 transition">
                                    <td class="p-4 font-bold text-brand-dark">{{ $item->invoice }}</td>
                                    <td class="p-4 text-stone-500">
                                        {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y, H:i:s') }} WIB
                                    </td>
                                    <td class="p-4 font-bold text-stone-800">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                    <td class="p-4">Rp {{ number_format($item->cash, 0, ',', '.') }}</td>
                                    <td class="p-4">Rp {{ number_format($item->change, 0, ',', '.') }}</td>
                                    <td class="p-4 text-center">
                                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                            Selesai
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="p-8 text-center text-stone-400">Belum ada transaksi recorded hari ini.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>