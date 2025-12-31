@extends('layouts.app')

@section('content')
    <div class="dashboard-card welcome">
        <h2>Selamat datang, {{ auth()->user()->name }} 👑</h2>
        <p>Kelola produk sembako, pantau pesanan, dan pantau penjualan warungmu.</p>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h3>📦 Manajemen Produk</h3>
            <p>Tambah, edit, atau hapus stok produk sembako.</p>
            <a href="{{ route('produks.index') }}">Kelola Produk</a>
        </div>
        <div class="dashboard-card">
            <h3>📝 Konfirmasi Pesanan</h3>
            <p>Lihat pesanan masuk dan proses pengirimannya.</p>
            <a href="/admin/pesanan">Lihat Pesanan</a>
        </div>
        <div class="dashboard-card">
            <h3>📊 Ringkasan Penjualan</h3>
            <p>Statistik penjualan dan performa warungmu.</p>
            <a href="/admin/laporan">Lihat Laporan</a>
        </div>
    </div>

    <style>
        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .welcome {
            background: linear-gradient(135deg, #5177ff, #4fc3f7);
            color: white;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .dashboard-card h3 {
            margin-bottom: 10px;
            color: #5177ff;
        }

        .dashboard-card a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        .dashboard-card a:hover {
            text-decoration: underline;
        }
    </style>
@endsection
