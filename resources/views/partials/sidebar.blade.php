<aside class="sidebar">

<ul style="list-style: none; padding: 0;">

    @if(auth()->user()->role === 'penjual')
        <li><a href="/admin/dashboard">🏠 Dashboard</a></li>
        <li><a href="{{ route('produks.index') }}">📦 Manajemen Produk</a></li>
        <li><a href="{{ route('admin.orders.index')}}">📋 Manajemen Pesanan</a></li>
        <li><a href="{{ route('profile.show') }}">👤 Profil</a></li>

    @elseif(auth()->user()->role === 'pelanggan')
        <li><a href="{{ route('pelanggan.home') }}"><i class="bi bi-house"></i> Home</a></li>
        <li><a href="{{ route('cart.store') }}"><i class="bi bi-cart"></i> Keranjang</a></li>
        <li><a href="{{ route('checkout.index') }}"><i class="bi bi-basket"></i> Checkout</a></li>
        <li><a href="{{ route('orders.index')}}"><i class="bi bi-clock-history"></i> Riwayat Pesanan</a></li>
        <li><a href="{{ route('profile.show') }}"><i class="bi bi-person-circle"></i> Profil</a></li>
    @endif

</ul>


<style>
    .sidebar {
        background: #f4f7ff;
        padding: 20px;
        width: 220px;
        min-height: 100vh;
        box-shadow: 2px 0 5px rgba(0,0,0,0.05);
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar li {
        margin-bottom: 15px;
    }

    .sidebar a {
        color: #34495e;
        text-decoration: none;
        font-weight: 500;
    }

    .sidebar a:hover {
        color: #5177ff;
    }
</style>
