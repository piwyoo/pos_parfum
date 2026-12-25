@extends('layouts.main')

@section('title', 'Parfum Custom - Imah Wangi')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h1 style="color:var(--color-gold);font-weight:800">Racik Parfum Sendiri</h1>
        <p class="lead text-muted">Geser bibit dan campuran 1-100 ml, harga langsung keluar</p>
        <p>Bibit Rp2.000/ml &bull; Campuran gratis sama dengan bibit &bull; Tambahan Rp1.000/ml</p>
    </div>

    <form action="{{ route('cart.add') }}" method="POST" id="custom-form">
        @csrf
        <input type="hidden" name="is_custom" value="1">
        <input type="hidden" name="product_name" id="product-name" value="Parfum Custom">
        <input type="hidden" name="price" id="final-price" value="0">
        <input type="hidden" name="quantity" value="1">
        <input type="hidden" name="selected_aromas" id="selected-aromas" value="">

        <div class="row g-4">
            <div class="col-lg-4 text-center"><div class="sticky-bottle">
                <div class="bottle-photo-wrap">
                    <img src="{{ asset('images/botol/chloe-putih-30.jpg') }}" alt="Botol parfum custom" class="bottle-photo" id="bottle-photo">
                    <div class="bottle-fill-area" id="fill-area"></div>
                    <div class="bottle-photo-label">IMAH WANGI<br><span id="isi-label">30 ml</span></div>
                </div>
                <p class="mt-3"><span class="legend bibit"></span> Bibit <span class="legend campuran ms-3"></span> Campuran</p>
                <h3 id="total-price">Rp0</h3>
                <p id="rincian" class="text-muted"></p>
                <div id="penuh-warning" class="alert alert-warning d-none fw-bold">Botol sudah penuh</div>
            </div></div>

            <div class="col-lg-8">
                <div class="card p-4 mb-4">
                    <h4>1. Pilih Botol</h4>
                    <div class="bottle-grid">
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Ramping" data-slug="ramping-10" data-ml="10" data-price="3000" data-img="{{ asset('images/botol/ramping-10.jpg') }}" data-fill="42,42,6,49" >
                            <img src="{{ asset('images/botol/ramping-10.jpg') }}" alt="Botol Ramping 10 ml">
                            <span>Botol Ramping<br><b>10 ml</b> - Rp3.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Hijau" data-slug="hijau-15" data-ml="15" data-price="3000" data-img="{{ asset('images/botol/hijau-15.jpg') }}" data-fill="35,36,6,39" >
                            <img src="{{ asset('images/botol/hijau-15.jpg') }}" alt="Botol Hijau 15 ml">
                            <span>Botol Hijau<br><b>15 ml</b> - Rp3.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol ADG Silver" data-slug="adg-silver-20" data-ml="20" data-price="4000" data-img="{{ asset('images/botol/adg-silver-30.jpg') }}" data-fill="30,32,6,42" >
                            <img src="{{ asset('images/botol/adg-silver-30.jpg') }}" alt="Botol ADG Silver 20 ml">
                            <span>Botol ADG Silver<br><b>20 ml</b> - Rp4.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Bola Silver" data-slug="bola-silver-30" data-ml="30" data-price="5000" data-img="{{ asset('images/botol/bola-silver-30.jpg') }}" data-fill="27,29,6,51" >
                            <img src="{{ asset('images/botol/bola-silver-30.jpg') }}" alt="Botol Bola Silver 30 ml">
                            <span>Botol Bola Silver<br><b>30 ml</b> - Rp5.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Frosted Hitam" data-slug="frosted-hitam-30" data-ml="30" data-price="5000" data-img="{{ asset('images/botol/frosted-hitam-30.jpg') }}" data-fill="20,21,6,46" >
                            <img src="{{ asset('images/botol/frosted-hitam-30.jpg') }}" alt="Botol Frosted Hitam 30 ml">
                            <span>Botol Frosted Hitam<br><b>30 ml</b> - Rp5.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Chloe Putih" data-slug="chloe-putih-30" data-ml="30" data-price="5000" data-img="{{ asset('images/botol/chloe-putih-30.jpg') }}" data-fill="24,25,9,41" checked>
                            <img src="{{ asset('images/botol/chloe-putih-30.jpg') }}" alt="Botol Chloe Putih 30 ml">
                            <span>Botol Chloe Putih<br><b>30 ml</b> - Rp5.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Casa Hitam" data-slug="casa-hitam-30" data-ml="30" data-price="5000" data-img="{{ asset('images/botol/casa-hitam-30.jpg') }}" data-fill="31,33,6,46" >
                            <img src="{{ asset('images/botol/casa-hitam-30.jpg') }}" alt="Botol Casa Hitam 30 ml">
                            <span>Botol Casa Hitam<br><b>30 ml</b> - Rp5.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol ADG Silver" data-slug="adg-silver-30" data-ml="30" data-price="5000" data-img="{{ asset('images/botol/adg-silver-30.jpg') }}" data-fill="30,32,6,42" >
                            <img src="{{ asset('images/botol/adg-silver-30.jpg') }}" alt="Botol ADG Silver 30 ml">
                            <span>Botol ADG Silver<br><b>30 ml</b> - Rp5.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Hitam Elegan" data-slug="hitam-elegan-35" data-ml="35" data-price="5000" data-img="{{ asset('images/botol/hitam-elegan-35.jpg') }}" data-fill="18,18,6,47" >
                            <img src="{{ asset('images/botol/hitam-elegan-35.jpg') }}" alt="Botol Hitam Elegan 35 ml">
                            <span>Botol Hitam Elegan<br><b>35 ml</b> - Rp5.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Chloe Putih" data-slug="chloe-putih-50" data-ml="50" data-price="10000" data-img="{{ asset('images/botol/chloe-putih-30.jpg') }}" data-fill="24,25,9,41" >
                            <img src="{{ asset('images/botol/chloe-putih-30.jpg') }}" alt="Botol Chloe Putih 50 ml">
                            <span>Botol Chloe Putih<br><b>50 ml</b> - Rp10.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Bintik Segitiga" data-slug="bintik-segitiga-50" data-ml="50" data-price="10000" data-img="{{ asset('images/botol/bintik-segitiga-50.jpg') }}" data-fill="32,33,5,55" >
                            <img src="{{ asset('images/botol/bintik-segitiga-50.jpg') }}" alt="Botol Bintik Segitiga 50 ml">
                            <span>Botol Bintik Segitiga<br><b>50 ml</b> - Rp10.000</span>
                        </label>
<label class="bottle-card">
                            <input type="radio" name="bottle_choice" class="bottle-choice" data-name="Botol Catur Besar" data-slug="catur-besar-100" data-ml="100" data-price="15000" data-img="{{ asset('images/botol/catur-besar-100.jpg') }}" data-fill="25,26,6,50" >
                            <img src="{{ asset('images/botol/catur-besar-100.jpg') }}" alt="Botol Catur Besar 100 ml">
                            <span>Botol Catur Besar<br><b>100 ml</b> - Rp15.000</span>
                        </label>
                    </div>
                </div>

                <div class="card p-4 mb-4">
                    <h4>2. Aroma Bibit</h4>
                    <div id="bibit-list">
                    <div class="bibit-item">
                    <select class="form-select form-select-lg mb-3 aroma-bibit">
                        @foreach($aromas as $category => $items)
                            <optgroup label="{{ $category }}">
                                @foreach($items as $aroma)
                                    <option value="{{ $aroma->id }}">{{ $aroma->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <label class="form-label">Bibit: <b><span class="bibit-val">15</span> ml</b> x Rp2.000</label>
                    <input type="range" min="1" max="100" value="15" class="form-range big-range bibit-slider">
                    <div class="d-flex justify-content-between"><span>1 ml</span><span>100 ml</span></div>
                    </div>
                    </div>
                    <button type="button" id="tambah-rasa" class="btn btn-outline-dark w-100 mt-3">+ Tambah Rasa Bibit</button>
                    <p class="text-muted mt-2 mb-0">Bisa mix beberapa aroma bibit, tiap aroma geser ml-nya sendiri.</p>
                </div>

                <div class="card p-4 mb-4">
                    <h4>3. Aroma Campuran</h4>
                    <label class="form-label">Campuran: <b><span id="campuran-val">15</span> ml</b></label>
                    <input type="range" id="campuran" min="0" max="100" value="15" class="form-range big-range">
                    <div class="d-flex justify-content-between"><span>0 ml</span><span>100 ml</span></div>
                    <p id="gratis-info" class="mt-2 mb-0"></p>
                </div>

                <button type="submit" class="btn btn-gold btn-lg w-100">Masukkan Keranjang</button>
            </div>
        </div>
    </form>
</div>

<style>
.bottle-photo-wrap{position:relative;width:300px;margin:0 auto}
.bottle-photo{width:100%;display:block;border-radius:24px}
.bottle-fill-area{position:absolute;left:31%;right:31%;bottom:12%;height:38%;border-radius:0 0 22px 22px;overflow:hidden;mix-blend-mode:multiply;opacity:.88}
.bottle-fill-area>div::after{content:'';position:absolute;top:-7px;left:-20%;width:140%;height:14px;border-radius:50%;background:inherit;animation:gelombang 2.2s ease-in-out infinite alternate}
@keyframes gelombang{from{transform:translateX(-4%) rotate(-1.5deg)}to{transform:translateX(4%) rotate(1.5deg)}}
.sticky-bottle{position:sticky;top:110px}
#fill-bibit,#fill-campuran{position:absolute;left:0;right:0;bottom:0;transition:height .25s ease}
#fill-bibit{background:linear-gradient(90deg,#b96a00,#ffb52e,#b96a00)}
#fill-campuran{background:linear-gradient(90deg,rgba(20,140,90,.9),rgba(80,220,160,.9),rgba(20,140,90,.9))}
.bottle-photo-label{position:absolute;left:50%;bottom:24%;transform:translateX(-50%);background:rgba(20,15,5,.88);color:#e7c65a;border:2px solid #e7c65a;border-radius:12px;padding:8px 14px;font-weight:800;letter-spacing:2px;font-size:.85rem}
.legend{display:inline-block;width:16px;height:16px;border-radius:4px;vertical-align:-2px}
.legend.bibit{background:#ffb52e}.legend.campuran{background:#35c98a}
.bottle-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:12px}
.bottle-card{border:2px solid #e3e3e3;border-radius:14px;padding:8px;text-align:center;cursor:pointer;background:#fff}
.bottle-card img{width:100%;height:150px;object-fit:contain}
.bottle-card:has(.bottle-choice:checked){border-color:var(--color-gold);box-shadow:0 0 0 3px rgba(212,175,55,.25)}
.bottle-choice{accent-color:#b8860b}
.big-range{height:2.2rem}.big-range::-webkit-slider-thumb{width:34px;height:34px}
</style>

@push('scripts')
<script>
const rupiah = n => 'Rp' + n.toLocaleString('id-ID');
function hitung() {
    const opt = document.querySelector('.bottle-choice:checked');
    const bottleMl = +opt.dataset.ml, bottlePrice = +opt.dataset.price;
    document.getElementById('bottle-photo').src = opt.dataset.img;
    const [fl, fr, fb, fh] = opt.dataset.fill.split(',');
    const fa = document.getElementById('fill-area');
    fa.style.left = fl + '%'; fa.style.right = fr + '%';
    fa.style.bottom = fb + '%'; fa.style.height = fh + '%';
    const bibitItems = [...document.querySelectorAll('.bibit-item')].map(item => ({
        name: item.querySelector('.aroma-bibit').selectedOptions[0].text,
        id: +item.querySelector('.aroma-bibit').value,
        ml: +item.querySelector('.bibit-slider').value
    }));
    const bibit = bibitItems.reduce((sum, x) => sum + x.ml, 0);
    let campuran = +document.getElementById('campuran').value;
    // Realistis: total isi tidak boleh melebihi ukuran botol
    const sliders = [...document.querySelectorAll('.bibit-slider')];
    let totalBibit = sliders.reduce((sum, el) => sum + (+el.value), 0);
    if (totalBibit > bottleMl) {
        let sisa = bottleMl;
        sliders.forEach(el => { el.value = Math.max(1, Math.min(+el.value, sisa)); sisa -= +el.value; });
        totalBibit = sliders.reduce((sum, el) => sum + (+el.value), 0);
    }
    if (totalBibit + campuran > bottleMl) {
        campuran = Math.max(0, bottleMl - totalBibit);
        document.getElementById('campuran').value = campuran;
    }
    const bibitFinal = [...document.querySelectorAll('.bibit-item')].map(item => ({
        name: item.querySelector('.aroma-bibit').selectedOptions[0].text,
        id: +item.querySelector('.aroma-bibit').value,
        ml: +item.querySelector('.bibit-slider').value
    }));
    const bibitTotal = bibitFinal.reduce((sum, x) => sum + x.ml, 0);
    const gratis = Math.min(campuran, bibitTotal);
    const bayar = Math.max(0, campuran - bibitTotal);
    const total = bottlePrice + bibitTotal * 2000 + bayar * 1000;
    const isi = bibitTotal + campuran;

    document.querySelectorAll('.bibit-item').forEach(item => item.querySelector('.bibit-val').textContent = item.querySelector('.bibit-slider').value);
    document.getElementById('campuran-val').textContent = campuran;
    document.getElementById('total-price').textContent = rupiah(total);
    document.getElementById('final-price').value = total;
    document.getElementById('isi-label').textContent = isi + ' / ' + bottleMl + ' ml';
    document.getElementById('gratis-info').innerHTML =
        'Campuran gratis <b>' + gratis + ' ml</b>' +
        (bayar > 0 ? ', campuran bayar <b>' + bayar + ' ml</b> x Rp1.000' : ', tidak ada campuran bayar');
    document.getElementById('rincian').textContent =
        'Botol ' + rupiah(bottlePrice) + ' + bibit ' + rupiah(bibitTotal * 2000) +
        (bayar > 0 ? ' + campuran ' + rupiah(bayar * 1000) : '') +
        '';

    document.getElementById('penuh-warning').classList.toggle('d-none', isi < bottleMl);
    const palette = [
        ['#d97706','#fbbf24'], ['#be185d','#f9a8d4'], ['#0f766e','#5eead4'],
        ['#7c3aed','#c4b5fd'], ['#b91c1c','#fca5a5'], ['#0369a1','#7dd3fc'],
        ['#a16207','#fde047'], ['#15803d','#86efac']
    ];
    const area = document.getElementById('fill-area');
    area.innerHTML = '';
    let bawah = 0;
    const lapisan = (ml, warna) => {
        if (ml <= 0) return;
        const div = document.createElement('div');
        div.style.cssText = 'position:absolute;left:0;right:0;transition:all .25s ease;' +
            'bottom:' + Math.min(100, bawah / bottleMl * 100) + '%;' +
            'height:' + Math.min(100, ml / bottleMl * 100) + '%;' +
            'background:linear-gradient(90deg,' + warna[0] + ',' + warna[1] + ',' + warna[0] + ')';
        area.appendChild(div);
        bawah += ml;
    };
    bibitFinal.forEach((x, i) => lapisan(x.ml, palette[i % palette.length]));
    lapisan(campuran, ['#047857','#6ee7b7']);

    const namaBibit = bibitFinal.map(x => x.name + ' ' + x.ml + 'ml').join(' + ');
    const namaCampuran = 'Campuran';
    document.getElementById('product-name').value =
        opt.dataset.name + ' ' + bottleMl + 'ml, bibit ' + namaBibit + ' + ' + namaCampuran + ' ' + campuran + 'ml, botol ' + bottleMl + 'ml';
    document.getElementById('selected-aromas').value = JSON.stringify([
        ...bibitFinal.map(x => ({type:'bibit', aroma_id:x.id, name:x.name, ml:x.ml})),
        {type:'campuran', ml:campuran, gratis_ml:gratis, bayar_ml:bayar}
    ]);
}
['campuran'].forEach(id =>
    document.getElementById(id).addEventListener('input', hitung));
document.querySelectorAll('.bottle-choice').forEach(el => el.addEventListener('change', hitung));
document.getElementById('bibit-list').addEventListener('input', hitung);
document.getElementById('tambah-rasa').addEventListener('click', () => {
    const clone = document.querySelector('.bibit-item').cloneNode(true);
    clone.querySelector('.bibit-slider').value = 5;
    const hapus = document.createElement('button');
    hapus.type = 'button'; hapus.className = 'btn btn-sm btn-outline-danger mb-3'; hapus.textContent = 'Hapus rasa ini';
    hapus.onclick = () => { clone.remove(); hitung(); };
    clone.prepend(hapus);
    document.getElementById('bibit-list').appendChild(clone);
    hitung();
});
const botolDipilih = new URLSearchParams(location.search).get('botol');
if (botolDipilih) {
    const pilihan = [...document.querySelectorAll('.bottle-choice')].find(el =>
        botolDipilih.startsWith(el.dataset.slug.replace(/-\d+$/, '')) && botolDipilih.endsWith('-' + el.dataset.ml));
    if (pilihan) pilihan.checked = true;
}
hitung();
</script>
@endpush
@endsection
