<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Aroma - POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #0d0614;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen text-slate-200">

    <div class="w-full max-w-md p-8 rounded-2xl shadow-2xl border border-amber-500/20" style="background-color: #12071f;">
        
        <!-- Logo / Icon -->
        <div class="flex justify-center mb-6">
            <div class="w-10 h-10 rounded-full border-2 border-amber-400 flex items-center justify-center bg-amber-400/10">
                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
            </div>
        </div>

        <!-- Title -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold tracking-widest text-amber-400 uppercase">Atelier Aroma</h1>
            <p class="text-xs text-slate-400 tracking-wider mt-1 uppercase">Point of Sale System</p>
        </div>

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-6 p-3 rounded-lg bg-red-900/40 border border-red-500/50 text-red-300 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ url('/login') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Username / Email</label>
                <input type="text" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 rounded-xl bg-amber-50 border border-amber-200/50 text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-400 font-medium">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 rounded-xl bg-amber-50 border border-amber-200/50 text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-400 font-medium">
            </div>

            <button type="submit" 
                class="w-full py-3.5 px-4 mt-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold uppercase tracking-wider transition-all duration-200 shadow-lg shadow-amber-500/20">
                Masuk ke Sistem
            </button>
        </form>

    </div>

</body>
</html>