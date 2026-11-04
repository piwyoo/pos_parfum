<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kasir - IMAH WANGI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#1a0c08',
                            surface: '#281510',
                            gold: '#d4af37',
                            lightGold: '#f3e5ab'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .perspective-1000 { perspective: 1000px; }
        .glass-card {
            background: rgba(40, 21, 16, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(212, 175, 55, 0.25);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6), 0 0 30px rgba(212, 175, 55, 0.15);
        }
        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.45;
        }
    </style>
</head>
<body class="bg-brand-dark min-h-screen flex items-center justify-center p-4 overflow-hidden relative font-sans text-stone-200">

    <!-- 3D BACKGROUND GLOW ORBS -->
    <div class="glow-orb w-96 h-96 bg-amber-600 top-10 right-10 animate-pulse"></div>
    <div class="glow-orb w-80 h-80 bg-brand-gold bottom-10 left-10 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="w-full max-w-md perspective-1000 relative z-10">
        <div class="glass-card rounded-3xl p-8 transition-all duration-500 hover:scale-[1.01]">
            
            <!-- LOGO 3D BADGE -->
            <div class="flex flex-col items-center mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-gold to-amber-700 flex items-center justify-center font-serif text-brand-dark font-black text-2xl shadow-xl shadow-amber-500/30 transform rotate-3 hover:rotate-0 transition duration-300 border border-brand-lightGold/40">
                    IW
                </div>
                <h1 class="font-serif font-extrabold text-xl text-transparent bg-clip-text bg-gradient-to-r from-brand-lightGold via-brand-gold to-amber-200 mt-3 tracking-wider">REGISTRASI KASIR</h1>
                <p class="text-[11px] text-amber-200/60 mt-0.5">Buat Akun Akses Sistem POS Imah Wangi</p>
            </div>

            <!-- ERROR ALERT -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 bg-red-950/60 border border-red-500/40 rounded-xl text-red-300 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- REGISTER FORM -->
            <form action="{{ route('register.perform') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-amber-100/80 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ahmad Kasir" class="w-full bg-brand-dark/80 border border-brand-gold/30 rounded-xl px-4 py-2.5 text-xs text-white placeholder-stone-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-amber-100/80 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="kasir@imahwangi.com" class="w-full bg-brand-dark/80 border border-brand-gold/30 rounded-xl px-4 py-2.5 text-xs text-white placeholder-stone-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-amber-100/80 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full bg-brand-dark/80 border border-brand-gold/30 rounded-xl px-4 py-2.5 text-xs text-white placeholder-stone-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-amber-100/80 mb-1.5">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" class="w-full bg-brand-dark/80 border border-brand-gold/30 rounded-xl px-4 py-2.5 text-xs text-white placeholder-stone-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition">
                </div>

                <button type="submit" class="w-full mt-2 bg-gradient-to-r from-brand-gold via-amber-500 to-amber-600 text-brand-dark font-extrabold text-xs py-3.5 rounded-xl shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 hover:scale-[1.02] active:scale-[0.98] transition duration-200 tracking-wider uppercase">
                    Daftar & Masuk Sekarang ✨
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-brand-gold/15 text-center text-xs text-stone-400">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-brand-gold hover:text-brand-lightGold underline underline-offset-4 transition">Login Disini</a>
            </div>

        </div>
    </div>

</body>
</html>