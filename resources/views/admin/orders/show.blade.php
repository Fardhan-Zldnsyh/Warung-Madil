@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary">📄 Detail Pesanan</h4>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
             Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light fw-bold">📌 Informasi Pemesan</div>
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $order->nama }}</p>
            <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
            <p><strong>Telepon:</strong> {{ $order->telepon }}</p>
            <p><strong>Total:</strong> <span class="text-success fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span></p>
            <p><strong>Metode Pembayaran:</strong> {{ $order->method_bayar}}</p>
            <p>
                <strong>Status:</strong>
                @php
                    $statusColors = [
                        'menunggu' => 'warning',
                        'dikonfirmasi' => 'primary',
                        'dikirim' => 'info',
                        'selesai' => 'success',
                        'ditolak' => 'danger',
                    ];
                @endphp
                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
        </div>
    </div>

    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="card shadow-sm mb-4 border-0">
        @csrf
        <div class="card-header bg-light fw-bold">Ubah Status Pesanan</div>
        <div class="card-body">
            <div class="mb-3">
                <label for="status" class="form-label">Status Baru</label>
                <select name="status" class="form-select" required>
                    <option value="menunggu" {{ $order->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="dikonfirmasi" {{ $order->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ $order->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
        </div>
        <div class="card-footer text-end bg-white border-top-0">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light fw-bold">📦 Produk dalam Pesanan</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product->nama_Produk }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->harga * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
