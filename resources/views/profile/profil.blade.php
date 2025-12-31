@extends('layouts.app')

@section('content')
<div class="container">
    <div class="grid-box">
        <div class="card wide glass-card">
            <div class="profile-header">
                <div class="avatar-circle">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="fw-bold">{{ auth()->user()->name }}</h2>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <hr class="my-3">

            <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                </div>

                @if (session('success'))
                    <p class="success-msg">{{ session('success') }}</p>
                @endif

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
        @if (auth()->user()->role === 'pelanggan')
            <div class="card info-box glass-card">
                <h3 class="icon-title">📦<br><small class="text-muted">Total Pesanan</small></h3>
                <p class="info-value">{{ $totalOrders }}</p>
            </div>

            <div class="card info-box glass-card">
                <h3 class="icon-title">🛒<br><small class="text-muted">Produk Disimpan</small></h3>
                <p class="info-value">{{ $cartCount }}</p>
            </div>
            <div class="card info-box glass-card">
                <h3 class="icon-title">🕒<br><small class="text-muted">Terakhir Login</small></h3>
                <p class="info-value">{{ \Carbon\Carbon::parse($lastLogin)->format('d M Y') }}</p>
            </div>
        @endif
    </div>
</div>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
    }

    .container {
        padding: 20px 30px;
    }

    .grid-box {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 20px;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .card {
        backdrop-filter: blur(10px);
        padding: 25px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .wide {
        grid-column: span 3;
        background: rgba(255, 255, 255, 0.7);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.4);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }

    .avatar-circle {
        width: 70px;
        height: 70px;
        background: #5177ff;
        color: white;
        font-size: 28px;
        font-weight: bold;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .text-muted {
        color: #666;
        font-size: 14px;
    }

    .profile-form .form-group {
        margin-bottom: 15px;
    }

    .profile-form label {
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
    }

    .profile-form input {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: all 0.2s;
    }

    .profile-form input:focus {
        border-color: #5177ff;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(81, 119, 255, 0.25);
    }

    .btn-save {
        margin-top: 15px;
        padding: 10px 24px;
        background-color: #5177ff;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease-in-out;
    }

    .btn-save:hover {
        background-color: #3a5de0;
    }

    .info-box {
        text-align: center;
        padding: 20px;
    }

    .icon-title {
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .info-value {
        font-size: 1.4rem;
        font-weight: bold;
        color: #333;
    }

    .success-msg {
        color: green;
        font-weight: bold;
        margin-top: 8px;
    }

    @media (max-width: 992px) {
        .grid-box {
            grid-template-columns: 1fr;
        }

        .wide {
            grid-column: span 1;
        }
    }
</style>
@endsection
