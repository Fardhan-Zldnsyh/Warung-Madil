@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4 text-primary">Daftar Pesanan</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Total</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr class="text-center">
                            <td>{{ $order->nama }}</td>
                            <td>{{ $order->alamat }}</td>
                            <td>{{ $order->telepon }}</td>
                            <td class="text-success fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>{{ $order->method_bayar }}</td>
                            <td>
                                @php
                                    $badgeClass = match($order->status) {
                                        'menunggu' => 'bg-warning text-dark',
                                        'dikonfirmasi' => 'bg-primary',
                                        'dikirim' => 'bg-info text-dark',
                                        'selesai' => 'bg-success',
                                        'ditolak' => 'bg-danger text-white',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="alert alert-warning text-center mb-0">
                                    Belum ada pesanan yang masuk.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($orders->hasPages())
            <div class="card-footer bg-white border-top-0 d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
