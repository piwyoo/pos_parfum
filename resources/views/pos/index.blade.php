<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMAH WANGI - POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
<body class="bg-stone-100 text-stone-800 font-sans flex h-screen overflow-hidden" x-data="posSystem()">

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
                <a href="<?php echo route('pos.index'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-dark text-brand-gold font-bold shadow">
                    <span>🛒 POS Kasir</span>
                </a>
                <a href="<?php echo route('pos.transactions'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
                    <span>📦 Transaksi</span>
                </a>
                <a href="<?php echo route('pos.stock'); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-stone-600 hover:bg-stone-50 transition">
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
        <header class="bg-white border-b border-stone-200 px-6 py-3 flex items-center justify-between shrink-0">
            <div class="relative w-96">
                <input type="text" x-model="search" placeholder="Cari nama produk..." class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2 text-xs text-stone-700 placeholder-stone-400 focus:outline-none focus:border-brand-gold">
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold text-stone-600">
                <span>Kasir Active | Imah Wangi</span>
            </div>
        </header>

        <div class="flex-1 flex overflow-hidden">
            <!-- PRODUCT LIST -->
            <section class="flex-1 p-6 space-y-6 overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white border border-stone-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
                        <div>
                            <p class="text-[11px] text-stone-400 font-semibold">Today's Sales</p>
                            <p class="text-base font-bold text-stone-800 mt-1">Rp <?php echo number_format($todaySales ?? 0, 0, ',', '.'); ?></p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">🛍️</div>
                    </div>
                    <div class="bg-white border border-stone-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
                        <div>
                            <p class="text-[11px] text-stone-400 font-semibold">Total Orders</p>
                            <p class="text-base font-bold text-stone-800 mt-1"><?php echo e($totalOrders ?? 0); ?></p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">🛒</div>
                    </div>
                    <div class="bg-white border border-stone-200 rounded-2xl p-4 flex items-center justify-between shadow-sm">
                        <div>
                            <p class="text-[11px] text-stone-400 font-semibold">Sisa Stok Bibit</p>
                            <p class="text-base font-bold text-stone-800 mt-1"><?php echo e($totalBibitStock ?? 0); ?> ml</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">🧪</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php if (isset($products) && count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                            <div x-show="filterProduct('<?php echo strtolower(addslashes($product->name)); ?>')" class="bg-white border border-stone-200 rounded-2xl p-3 flex flex-col justify-between hover:shadow-md transition">
                                <div class="space-y-2">
                                    <div class="w-full h-28 rounded-xl bg-stone-100 flex items-center justify-center text-3xl">✨</div>
                                    <div>
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-brand-gold bg-brand-dark px-2 py-0.5 rounded">
                                            <?php echo e($product->category->name ?? 'Parfum'); ?>
                                        </span>
                                        <h3 class="font-bold text-xs text-stone-800 leading-snug mt-1"><?php echo e($product->name); ?></h3>
                                        <p class="text-[11px] text-stone-400 mt-0.5">Stok: <?php echo e($product->stock ?? $product->stok ?? 0); ?> ml</p>
                                    </div>
                                </div>

                                <div class="mt-3 pt-2 border-t border-stone-100 flex justify-between items-center">
                                    <span class="text-xs font-bold text-brand-dark">Rp <?php echo number_format($product->price ?? 150000, 0, ',', '.'); ?></span>
                                    <button type="button" @click="addToCart(<?php echo $product->id; ?>, '<?php echo addslashes($product->name); ?>', <?php echo (int)($product->price ?? 150000); ?>)" class="w-8 h-8 rounded-full bg-brand-dark text-brand-gold font-bold text-base flex items-center justify-center hover:bg-brand-surface shadow transition cursor-pointer">
                                        +
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>

            <!-- CURRENT ORDER PANEL -->
            <aside class="w-96 bg-white border-l border-stone-200 flex flex-col shrink-0 shadow-sm">
                <div class="p-5 border-b border-stone-100 flex justify-between items-center">
                    <h2 class="font-serif font-bold text-base text-brand-dark">Current Order</h2>
                    <button type="button" @click="cart = []; cash = 0" class="text-[11px] text-stone-400 hover:text-red-500 cursor-pointer">Reset</button>
                </div>

                <div class="flex-1 p-5 space-y-3 overflow-y-auto">
                    <template x-if="cart.length === 0">
                        <div class="h-full flex flex-col items-center justify-center text-center text-stone-400 py-12">
                            <span class="text-3xl mb-2">🛍️</span>
                            <p class="text-xs">Keranjang masih kosong</p>
                        </div>
                    </template>

                    <template x-for="(item, index) in cart" :key="index">
                        <div class="flex justify-between items-center p-3 border border-stone-100 rounded-xl bg-stone-50">
                            <div>
                                <p class="font-bold text-xs text-stone-800" x-text="item.name"></p>
                                <p class="text-xs font-bold text-brand-dark mt-0.5" x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="item.qty > 1 ? item.qty-- : cart.splice(index, 1)" class="w-6 h-6 rounded bg-white border border-stone-200 text-stone-700 text-xs font-bold shadow-sm cursor-pointer">-</button>
                                <span class="text-xs font-bold w-4 text-center text-stone-800" x-text="item.qty"></span>
                                <button type="button" @click="item.qty++" class="w-6 h-6 rounded bg-white border border-stone-200 text-stone-700 text-xs font-bold shadow-sm cursor-pointer">+</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-5 border-t border-stone-100 bg-stone-50/50 space-y-3">
                    <div class="space-y-1.5 text-xs text-stone-500">
                        <div class="flex justify-between border-t border-stone-200 text-stone-800 font-bold text-sm pt-2">
                            <span>Total:</span>
                            <span class="text-brand-dark text-base" x-text="'Rp ' + totalPrice().toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="space-y-1 pt-1">
                        <label class="text-[11px] text-stone-500 font-semibold">Uang Tunai (Cash):</label>
                        <input type="number" x-model.number="cash" placeholder="Masukkan nominal..." class="w-full bg-white border border-stone-200 rounded-xl px-3 py-2 text-xs text-stone-800 focus:outline-none focus:border-brand-gold">
                    </div>

                    <div class="flex justify-between text-xs font-semibold text-stone-600">
                        <span>Kembalian:</span>
                        <span class="text-brand-dark" x-text="'Rp ' + (cash >= totalPrice() ? (cash - totalPrice()).toLocaleString('id-ID') : '0')"></span>
                    </div>

                    <button type="button" @click="processCheckout()" :disabled="cart.length === 0 || cash < totalPrice()" class="w-full bg-brand-dark text-brand-gold font-bold text-xs py-3.5 rounded-xl hover:bg-brand-surface transition shadow-md disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                        Bayar & Cetak Struk
                    </button>
                </div>
            </aside>
        </div>
    </div>

    <!-- LOGIKA JAVASCRIPT & STRUK -->
    <script>
        function posSystem() {
            return {
                search: '',
                cart: [],
                cash: 0,
                filterProduct(name) {
                    return name.toLowerCase().includes(this.search.toLowerCase());
                },
                addToCart(id, name, price) {
                    let existing = this.cart.find(c => c.product_id === id);
                    if (existing) {
                        existing.qty++;
                    } else {
                        this.cart.push({ product_id: id, name: name, price: Number(price), qty: 1 });
                    }
                },
                totalPrice() {
                    return this.cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
                },
                async processCheckout() {
                    if (this.cart.length === 0 || this.cash < this.totalPrice()) return;

                    try {
                        let res = await fetch("<?php echo route('pos.checkout'); ?>", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "<?php echo csrf_token(); ?>"
                            },
                            body: JSON.stringify({ cart: this.cart, cash: this.cash })
                        });
                        let data = await res.json();
                        if (data.status === 'success') {
                            this.printReceipt(data.invoice, [...this.cart], this.totalPrice(), this.cash, (this.cash - this.totalPrice()));
                            this.cart = [];
                            this.cash = 0;
                            setTimeout(() => { location.reload(); }, 1000);
                        } else {
                            alert('Gagal: ' + data.message);
                        }
                    } catch (e) {
                        alert('Terjadi kesalahan koneksi saat checkout.');
                    }
                },
                printReceipt(invoice, items, total, cash, change) {
                    let receiptWindow = window.open('', '_blank', 'width=380,height=600');
                    let itemsHtml = items.map(i => `
                        <tr>
                            <td style="padding: 4px 0;">${i.name}<br><small style="color:#666;">Qty: ${i.qty} x Rp ${i.price.toLocaleString('id-ID')}</small></td>
                            <td style="text-align: right; vertical-align: top; font-weight: bold;">Rp ${(i.price * i.qty).toLocaleString('id-ID')}</td>
                        </tr>
                    `).join('');

                    receiptWindow.document.write(`
                        <html>
                        <head>
                            <title>Struk - ${invoice}</title>
                            <style>
                                body { font-family: 'Courier New', Courier, monospace; font-size: 11px; padding: 15px; margin: 0; color: #281510; }
                                .header { text-align: center; border-bottom: 2px dashed #281510; padding-bottom: 8px; margin-bottom: 10px; }
                                .brand { font-size: 18px; font-weight: bold; letter-spacing: 1px; }
                                .sub { font-size: 9px; color: #555; }
                                table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                                .divider { border-top: 1px dashed #281510; margin: 8px 0; }
                                .flex { display: flex; justify-content: space-between; margin: 3px 0; }
                                .bold { font-weight: bold; }
                                .footer { text-align: center; margin-top: 15px; font-size: 9px; color: #555; border-top: 1px dashed #281510; padding-top: 8px; }
                            </style>
                        </head>
                        <body>
                            <div class="header">
                                <div class="brand">IMAH WANGI</div>
                                <div class="sub">Parfumerie & Luxury Scents</div>
                                <div class="sub">Jl. Utama Main Store No. 1</div>
                            </div>
                            <div><strong>No. Invoice :</strong> ${invoice}</div>
                            <div><strong>Tanggal     :</strong> ${new Date().toLocaleString('id-ID')}</div>
                            <div class="divider"></div>
                            <table>${itemsHtml}</table>
                            <div class="divider"></div>
                            <div class="flex bold" style="font-size: 13px;"><span>TOTAL:</span><span>Rp ${total.toLocaleString('id-ID')}</span></div>
                            <div class="flex"><span>TUNAI:</span><span>Rp ${cash.toLocaleString('id-ID')}</span></div>
                            <div class="flex"><span>KEMBALI:</span><span>Rp ${change.toLocaleString('id-ID')}</span></div>
                            <div class="footer">
                                Terimakasih telah berbelanja di Imah Wangi<br>
                                * Barang yang sudah dibeli tidak dapat ditukar *
                            </div>
                            <script>
                                window.onload = function() { window.print(); window.close(); }
                            <\/script>
                        </body>
                        </html>
                    `);
                    receiptWindow.document.close();
                }
            }
        }
    </script>
</body>
</html>