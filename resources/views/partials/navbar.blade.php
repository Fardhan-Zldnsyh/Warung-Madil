<header class="navbar">
    <h2 class="brand">WARUNG-MADIL</h2>
    <div class="user">
        <span>{{ auth()->user()->name }}</span> |
        <a href="{{ route('logout') }}" style="color: white;">Logout</a>
    </div>
</header>

<style>
    .navbar {
        background: #5177ff;
        color: white;
        display: flex;
        justify-content: space-between;
        padding: 15px 30px;
        align-items: center;
    }

    .brand {
        font-size: 20px;
        font-weight: bold;
    }

    .user {
        font-size: 14px;
    }
</style>
