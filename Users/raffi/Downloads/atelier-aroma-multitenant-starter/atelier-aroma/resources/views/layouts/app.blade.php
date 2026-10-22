<div class="space-y-1">
    <a href="{{ route('pos') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('pos') ? 'active' : '' }}">Kasir</a>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.products') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('admin.products*') ? 'active' : '' }}">Produk</a>
        <a href="{{ route('admin.categories') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">Kategori</a>
        <a href="{{ route('admin.stock') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('admin.stock*') ? 'active' : '' }}">Stok</a>
        <a href="{{ route('admin.reports') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">Laporan</a>
        <a href="{{ route('admin.users') }}" class="nav-link block px-3 py-2 rounded-lg opacity-80 hover:opacity-100 {{ request()->routeIs('admin.users*') ? 'active' : '' }}">Akun</a>
    @endif
</div>