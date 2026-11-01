let cart = [];

// State Pesan Biasa (Single)
let singleBottleSize = 30;
let singleRatio = "2:1";
let singlePrice = 0;

// State Racik Custom (Mix 2 Rasa)
let blendBottleSize = 30;
let blendRatio = "2:1";
let blendPrice = 0;

// ==========================================
// 1. FITUR PESAN BIASA (SINGLE VARIANT)
// ==========================================
function openPesanModal(id, name, price) {
    document.getElementById("pesan-id").value = id;
    document.getElementById("pesan-name").value = name;
    document.getElementById("pesan-baseprice").value = price;

    setSingleSize(30);
    setSingleRatio("2:1");
    document.getElementById("pesan-modal").classList.remove("hidden");
}

function closePesanModal() {
    document.getElementById("pesan-modal").classList.add("hidden");
}

function setSingleSize(sz) {
    singleBottleSize = sz;
    document
        .querySelectorAll(".btn-single-size")
        .forEach(
            (b) =>
                (b.className =
                    "btn-single-size py-2 text-xs font-bold rounded-xl border border-slate-700 bg-[#1a0b2e] text-slate-300"),
        );
    const el = document.getElementById("psize-" + sz);
    if (el)
        el.className =
            "btn-single-size py-2 text-xs font-bold rounded-xl border border-amber-500 bg-amber-500/20 text-amber-300";
    calcSingleModal();
}

function setSingleRatio(rt) {
    singleRatio = rt;
    document
        .querySelectorAll(".btn-single-ratio")
        .forEach(
            (b) =>
                (b.className =
                    "btn-single-ratio p-2 rounded-xl border border-slate-700 bg-[#1a0b2e] text-center"),
        );
    const el = document.getElementById("pratio-" + rt.replace(":", "-"));
    if (el)
        el.className =
            "btn-single-ratio p-2 rounded-xl border border-amber-500 bg-amber-500/20 text-amber-300";
    calcSingleModal();
}

function calcSingleModal() {
    let bibit = Math.round(
        singleBottleSize *
            (singleRatio === "1:1" ? 0.5 : singleRatio === "2:1" ? 0.66 : 0.75),
    );
    let campuran = singleBottleSize - bibit;
    let basePrice =
        parseFloat(document.getElementById("pesan-baseprice").value) || 0;
    let bottleCost =
        singleBottleSize === 20
            ? 3000
            : singleBottleSize === 50
              ? 5000
              : singleBottleSize === 100
                ? 7000
                : 4000;

    singlePrice = Math.round(bibit * (basePrice / 30) + bottleCost);

    document.getElementById("pesan-bibit-ml").innerText = bibit + " ml";
    document.getElementById("pesan-campuran-ml").innerText = campuran + " ml";
    document.getElementById("pesan-subtotal").innerText =
        "Rp " + singlePrice.toLocaleString("id-ID");
}

function addSingleToCart(e) {
    e.preventDefault();
    cart.push({
        id: Date.now(),
        product_id: document.getElementById("pesan-id").value, // Mengirim ID produk ke cart
        name: document.getElementById("pesan-name").value,
        type: "Single",
        size: singleBottleSize,
        ratio: singleRatio,
        price: singlePrice,
        qty: 1,
    });
    closePesanModal();
    renderCart();
}
// ==========================================
// 2. FITUR RACIK CUSTOM (MIX 2 RASA)
// ==========================================
function openRacikModal() {
    setBlendSize(30);
    setBlendRatio("2:1");
    updateMixSlider();
    document.getElementById("racik-modal").classList.remove("hidden");
}

function closeRacikModal() {
    document.getElementById("racik-modal").classList.add("hidden");
}

function updateMixSlider() {
    let pct1 = document.getElementById("mix-slider").value;
    let pct2 = 100 - pct1;
    document.getElementById("mix-pct1-label").innerText = pct1 + "%";
    document.getElementById("mix-pct2-label").innerText = pct2 + "%";
    calcBlendModal();
}

function setBlendSize(sz) {
    blendBottleSize = sz;
    document
        .querySelectorAll(".btn-blend-size")
        .forEach(
            (b) =>
                (b.className =
                    "btn-blend-size py-2 text-xs font-bold rounded-xl border border-slate-700 bg-[#1a0b2e] text-slate-300"),
        );
    const el = document.getElementById("bsize-" + sz);
    if (el)
        el.className =
            "btn-blend-size py-2 text-xs font-bold rounded-xl border border-amber-500 bg-amber-500/20 text-amber-300";
    calcBlendModal();
}

function setBlendRatio(rt) {
    blendRatio = rt;
    document
        .querySelectorAll(".btn-blend-ratio")
        .forEach(
            (b) =>
                (b.className =
                    "btn-blend-ratio p-2 rounded-xl border border-slate-700 bg-[#1a0b2e] text-center"),
        );
    const el = document.getElementById("bratio-" + rt.replace(":", "-"));
    if (el)
        el.className =
            "btn-blend-ratio p-2 rounded-xl border border-amber-500 bg-amber-500/20 text-amber-300";
    calcBlendModal();
}

function calcBlendModal() {
    let totalBibitMl = Math.round(
        blendBottleSize *
            (blendRatio === "1:1" ? 0.5 : blendRatio === "2:1" ? 0.66 : 0.75),
    );
    let campuranMl = blendBottleSize - totalBibitMl;

    let pct1 = parseInt(document.getElementById("mix-slider").value) / 100;

    let bibit1Ml = Math.round(totalBibitMl * pct1);
    let bibit2Ml = totalBibitMl - bibit1Ml;

    let sel1 = document.getElementById("blend-aroma1");
    let sel2 = document.getElementById("blend-aroma2");

    let price1Base =
        sel1 && sel1.selectedIndex >= 0
            ? parseFloat(
                  sel1.options[sel1.selectedIndex].getAttribute("data-price"),
              ) || 0
            : 0;
    let price2Base =
        sel2 && sel2.selectedIndex >= 0
            ? parseFloat(
                  sel2.options[sel2.selectedIndex].getAttribute("data-price"),
              ) || 0
            : 0;

    let costBibit1 = bibit1Ml * (price1Base / 30);
    let costBibit2 = bibit2Ml * (price2Base / 30);
    let bottleCost =
        blendBottleSize === 20
            ? 3000
            : blendBottleSize === 50
              ? 5000
              : blendBottleSize === 100
                ? 7000
                : 4000;

    blendPrice = Math.round(costBibit1 + costBibit2 + bottleCost);

    document.getElementById("blend-bibit-detail").innerText =
        `${totalBibitMl} ml (${bibit1Ml}ml + ${bibit2Ml}ml)`;
    document.getElementById("blend-campuran-ml").innerText = campuranMl + " ml";
    document.getElementById("blend-subtotal").innerText =
        "Rp " + blendPrice.toLocaleString("id-ID");
}

function addBlendToCart(e) {
    e.preventDefault();
    let sel1 = document.getElementById("blend-aroma1");
    let sel2 = document.getElementById("blend-aroma2");

    if (!sel1 || !sel2 || sel1.selectedIndex <= 0 || sel2.selectedIndex <= 0) {
        alert("Silakan pilih 2 varian rasa parfum!");
        return;
    }

    let opt1 = sel1.options[sel1.selectedIndex];
    let opt2 = sel2.options[sel2.selectedIndex];

    if (opt1.value === opt2.value && opt1.value !== "") {
        alert("Pilih 2 varian rasa parfum yang berbeda!");
        return;
    }

    let name1 = opt1.getAttribute("data-name") || opt1.text;
    let name2 = opt2.getAttribute("data-name") || opt2.text;
    let pct1 = document.getElementById("mix-slider").value;
    let pct2 = 100 - pct1;

    cart.push({
        id: Date.now(),
        name: `Mix: ${name1} (${pct1}%) + ${name2} (${pct2}%)`,
        type: "Racikan Custom",
        size: blendBottleSize,
        ratio: blendRatio,
        price: blendPrice,
        qty: 1,
    });

    closeRacikModal();
    renderCart();
}

// ==========================================
// 3. KERANJANG BELANJA
// ==========================================
function updateQty(id, diff) {
    let item = cart.find((i) => i.id === id);
    if (item) {
        item.qty += diff;
        if (item.qty <= 0) cart = cart.filter((i) => i.id !== id);
    }
    renderCart();
}

function renderCart() {
    const container = document.getElementById("cart-items");
    const totalEl = document.getElementById("cart-total");
    const countEl = document.getElementById("cart-count");
    const btn = document.getElementById("checkout-btn");

    if (cart.length === 0) {
        container.innerHTML = `<div class="h-full flex flex-col items-center justify-center text-center p-6 text-slate-500"><p class="text-sm">Belum ada item di keranjang.</p></div>`;
        totalEl.innerText = "Rp 0";
        countEl.innerText = "0 Botol";
        btn.disabled = true;
        btn.className =
            "w-full py-3.5 bg-slate-800 text-slate-500 font-bold rounded-xl text-sm uppercase tracking-wider cursor-not-allowed transition";
        return;
    }

    let html = "";
    let total = 0;
    let totalItems = 0;

    cart.forEach((item) => {
        let subtotal = item.price * item.qty;
        total += subtotal;
        totalItems += item.qty;

        html += `
            <div class="bg-[#1a0b2e] p-3 rounded-xl border border-amber-500/10 flex justify-between items-center">
                <div class="pr-2">
                    <h4 class="text-xs font-bold text-slate-100">${item.name}</h4>
                    <p class="text-[10px] text-amber-400 font-semibold mt-0.5">${item.size}ml | Rasio ${item.ratio} - Rp ${item.price.toLocaleString("id-ID")}</p>
                </div>
                <div class="flex items-center gap-2 bg-[#0d0614] px-2 py-1 rounded-lg border border-slate-800 shrink-0">
                    <button onclick="updateQty(${item.id}, -1)" class="text-amber-400 font-bold px-1">-</button>
                    <span class="text-xs font-bold px-1">${item.qty}</span>
                    <button onclick="updateQty(${item.id}, 1)" class="text-amber-400 font-bold px-1">+</button>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    totalEl.innerText = "Rp " + total.toLocaleString("id-ID");
    countEl.innerText = totalItems + " Botol";
    btn.disabled = false;
    btn.className =
        "w-full py-3.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-xl text-sm uppercase tracking-wider transition shadow-lg shadow-amber-500/20 cursor-pointer";
}

// ==========================================
// 4. STRUK PEMBAYARAN & CETAK
// ==========================================
function processCheckout() {
    let total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    document.getElementById("struk-date").innerText = new Date().toLocaleString(
        "id-ID",
    );
    document.getElementById("struk-grand-total").innerText =
        "Rp " + total.toLocaleString("id-ID");

    let itemsContainer = document.getElementById("struk-items");
    let html = "";
    cart.forEach((item) => {
        html += `
            <div class="mb-2">
                <div class="font-bold text-slate-900">${item.name}</div>
                <div class="flex justify-between text-slate-600">
                    <span>${item.qty}x ${item.size}ml (${item.ratio}) @ Rp ${item.price.toLocaleString("id-ID")}</span>
                    <span class="font-semibold text-slate-900">Rp ${(item.price * item.qty).toLocaleString("id-ID")}</span>
                </div>
            </div>
        `;
    });
    itemsContainer.innerHTML = html;

    document.getElementById("pay-cash").value = "";
    document.getElementById("struk-change").innerText = "Rp 0";
    document.getElementById("struk-modal").classList.remove("hidden");
}

function calculateChange() {
    let total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    let pay = parseFloat(document.getElementById("pay-cash").value) || 0;
    let change = pay - total;
    document.getElementById("struk-change").innerText =
        "Rp " + (change >= 0 ? change.toLocaleString("id-ID") : "0");
}

function closeStrukModal() {
    document.getElementById("struk-modal").classList.add("hidden");
}

function printStruk() {
    let cash = parseFloat(document.getElementById("pay-cash").value) || 0;

    fetch("/checkout", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
        },
        body: JSON.stringify({
            cart: cart,
            cash: cash,
        }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data.status === "success") {
                window.print();
                cart = [];
                renderCart();
                closeStrukModal();
                location.reload();
            } else {
                alert("Gagal menyimpan transaksi: " + data.message);
            }
        })
        .catch((err) => {
            console.error(err);
            alert("Terjadi kesalahan koneksi server.");
        });
}
