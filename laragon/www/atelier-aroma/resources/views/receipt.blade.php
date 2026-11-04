<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran #{{ $sale->id_transaksi }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 0 auto; padding: 10px; font-size: 12px; }
        .text-center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 8px 0; }
        .flex { display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="text-center">
        <h2>ATELIER AROMA</h2>
        <p>Toko Parfum Eksklusif<br>Nota Pembayaran</p>
    </div>
    
    <div class="line"></div>
    <p>ID Transaksi: #{{ $sale->id_transaksi }}<br>
    Tanggal: {{ $sale->created_at }}<br>
    Kasir: {{ $sale->kasir_name }}</p>
    <div class="line"></div>

    @foreach($items as $item)
        <div>
            <p style="margin:2px 0;"><strong>{{ $item->product_name }}</strong></p>
            <div class="flex">
                <span>{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="line"></div>
    <div class="flex font-bold">
        <span>TOTAL:</span>
        <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
    </div>
    <div class="line"></div>

    <div class="text-center" style="margin-top:15px;">
        <p>Terima kasih atas kunjungan Anda!<br><em>Fragrance that defines you.</em></p>
        <button onclick="window.print()" class="no-print" style="padding:5px 15px; cursor:pointer;">Cetak Struk</button>
        <a href="/" class="no-print" style="margin-left:10px;">Kembali</a>
    </div>
</body>
</html>