<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Atelier Aroma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        violetDark: '#12071f',
                        violetCard: '#1d0f30',
                        goldAccent: '#d4af37',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-violetDark text-white p-8 select-none">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-goldAccent uppercase tracking-wider">Laporan Penjualan</h1>
            <p class="text-xs text-gray-400 mt-1">Ringkasan transaksi dan omset toko</p>
        </div>
        <a href="/" class="bg-violetCard border border-goldAccent/40 text-goldAccent px-4 py-2 rounded-lg text-sm hover:border-goldAccent transition">← Kembali ke Kasir</a>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8">
        <div class="bg-violetCard border border-goldAccent/30 p-6 rounded-xl shadow-lg">
            <p class="text-gray-400 text-xs uppercase font-bold tracking-wider">Total Omset Penjualan</p>
            <h2 class="text-3xl font-bold text-goldAccent mt-2">Rp {{ number_format($totalSales, 0, ',', '.') }}</h2>
        </div>
        <div class="bg-violetCard border border-goldAccent/30 p-6 rounded-xl shadow-lg">
            <p class="text-gray-400 text-xs uppercase font-bold tracking-wider">Total Transaksi</p>
            <h2 class="text-3xl font-bold text-white mt-2">{{ $totalTransactions }} Transaksi</h2>
        </div>
    </div>

    <div class="bg-violetCard border border-goldAccent/30 rounded-xl p-6 shadow-xl">
        <h3 class="text-lg font-bold text-goldAccent mb-4 uppercase tracking-wide">Riwayat Transaksi Terakhir</h3>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-goldAccent/20 text-goldAccent">
                    <th class="pb-3">ID Transaksi</th>
                    <th class="pb-3">Kasir</th>
                    <th class="pb-3">Tanggal</th>
                    <th class="pb-3">Total</th>
                    <th class="pb-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentSales as $sale)
                    <tr class="border-b border-goldAccent/10">
                        <td class="py-3 font-semibold">#{{ $sale->id_transaksi }}</td>
                        <td class="py-3">{{ $sale->kasir_name }}</td>
                        <td class="py-3 text-gray-300 text-xs">{{ $sale->created_at }}</td>
                        <td class="py-3 text-goldAccent font-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td class="py-3 text-center">
                            <a href="/receipt/{{ $sale->id_transaksi }}" class="bg-goldAccent/20 text-goldAccent px-3 py-1 rounded text-xs hover:bg-goldAccent hover:text-violetDark transition font-semibold">Cetak Struk</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>