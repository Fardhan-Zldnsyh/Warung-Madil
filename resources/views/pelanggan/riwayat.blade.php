@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i>Riwayat Pesanan</h4>

    @forelse ($orders as $order)
        <div class="card border-0 shadow-sm mb-4 rounded-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center rounded-top-4 px-4 py-3 border-bottom">
                <div>
                    <strong>#{{ $order->id }}</strong>
                    <small class="text-muted ms-2">{{ $order->created_at->format('d M Y, H:i') }}</small>
                </div>
                <span class="badge
                    @if($order->status == 'menunggu') bg-warning text-dark
                    @elseif($order->status == 'dikonfirmasi') bg-primary
                    @elseif($order->status == 'dikirim') bg-info text-dark
                    @elseif($order->status == 'selesai') bg-success
                    @elseif($order->status == 'ditolak') bg-danger
                    @else bg-secondary
                    @endif
                text-uppercase">
                    {{ $order->status }}
                </span>
            </div>

            <div class="card-body px-4 py-3">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div>{{ $item->product->nama_Produk }}</div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-light d-flex justify-content-end rounded-bottom-4 py-3 px-4">
                <div class="fw-bold fs-5 text-primary">
                    Total: Rp {{ number_format($order->total, 0, ',', '.') }}
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>Belum ada pesanan.
        </div>
    @endforelse
</div>
@endsection
