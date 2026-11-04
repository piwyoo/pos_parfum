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
                <a href="{{ route('pos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>🛒 POS Kasir</span>
                </a>
                <a href="{{ route('pos.transactions') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>📦 Transaksi</span>
                </a>
                <a href="{{ route('pos.stock') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>🧪 Stok Bibit</span>
                </a>
                <a href="{{ route('pos.reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-dark text-brand-gold font-bold shadow">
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
                <h2 class="font-serif font-bold text-xl text-brand-dark">Laporan Omset & Penjualan</h2>
                <p class="text-xs text-stone-400">Ringkasan transaksi harian secara otomatis dan akurat.</p>
            </div>
        </header>

        <main class="flex-1 p-8 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-200 text-stone-400 text-[11px] uppercase tracking-wider">
                            <th class="p-4">Tanggal Penjualan</th>
                            <th class="p-4">Jumlah Transaksi</th>
                            <th class="p-4">Total Pendapatan (Omset)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-xs text-stone-700">
                        @if (isset($dailyReports) && count($dailyReports) > 0)
                            @foreach ($dailyReports as $report)
                                <tr class="hover:bg-stone-50/60 transition">
                                    <td class="p-4 font-bold text-brand-dark">
                                        {{ \Carbon\Carbon::parse($report->date)->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="p-4 font-semibold text-stone-600">{{ $report->total_orders }} Pesanan</td>
                                    <td class="p-4 font-bold text-emerald-700">Rp {{ number_format($report->total_sales, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="p-8 text-center text-stone-400">Belum ada data laporan penjualan.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>