<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir - IMAH WANGI</title>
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
        .preserve-3d { transform-style: preserve-3d; }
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
    <div class="glow-orb w-96 h-96 bg-amber-600 top-10 left-10 animate-pulse"></div>
    <div class="glow-orb w-80 h-80 bg-brand-gold bottom-10 right-10 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="w-full max-w-md perspective-1000 relative z-10">
        <div class="glass-card rounded-3xl p-8 transition-all duration-500 hover:scale-[1.01]">
            
            <!-- LOGO 3D BADGE -->
            <div class="flex flex-col items-center mb-8">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-brand-gold to-amber-700 flex items-center justify-center font-serif text-brand-dark font-black text-3xl shadow-2xl shadow-amber-500/30 transform -rotate-3 hover:rotate-0 transition duration-300 border border-brand-lightGold/40">
                    IW
                </div>
                <h1 class="font-serif font-extrabold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-brand-lightGold via-brand-gold to-amber-200 mt-4 tracking-wider">IMAH WANGI</h1>
                <p class="text-xs text-amber-200/60 mt-1 uppercase tracking-widest font-semibold">Luxury Parfumerie POS</p>
            </div>

            <!-- ERROR ALERT -->
            @if ($errors->any())
                <div class="mb-6 p-3.5 bg-red-950/60 border border-red-500/40 rounded-xl text-red-300 text-xs text-center backdrop-blur-md">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form action="{{ route('login.perform') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-amber-100/80 mb-2">Alamat Email Kasir</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="kasir@imahwangi.com" class="w-full bg-brand-dark/80 border border-brand-gold/30 rounded-xl px-4 py-3 text-xs text-white placeholder-stone-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-amber-100/80 mb-2">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-brand-dark/80 border border-brand-gold/30 rounded-xl px-4 py-3 text-xs text-white placeholder-stone-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition">
                </div>

                <div class="flex items-center justify-between text-xs text-stone-400">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-brand-gold rounded">
                        <span>Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-brand-gold via-amber-500 to-amber-600 text-brand-dark font-extrabold text-xs py-3.5 rounded-xl shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 hover:scale-[1.02] active:scale-[0.98] transition duration-200 tracking-wider uppercase">
                    Masuk ke Kasir 🚀
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-brand-gold/15 text-center text-xs text-stone-400">
                Belum memiliki akun kasir? 
                <a href="{{ route('register') }}" class="font-bold text-brand-gold hover:text-brand-lightGold underline underline-offset-4 transition">Daftar Akun Baru</a>
            </div>

        </div>
    </div>

</body>
</html>