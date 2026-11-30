@extends('layouts.app')

@section('title', 'Dashboard - OtoFix')
@section('page-title', 'Dashboard Operasional')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <span class="text-muted small fw-semibold">Unit Antri</span>
            <h3 class="fw-bold text-warning mt-1 mb-0">{{ $antri }} Motor</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <span class="text-muted small fw-semibold">Sedang Dikerjakan</span>
            <h3 class="fw-bold text-primary mt-1 mb-0">{{ $dikerjakan }} Motor</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <span class="text-muted small fw-semibold">Servis Selesai</span>
            <h3 class="fw-bold text-success mt-1 mb-0">{{ $selesai }} Motor</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <span class="text-muted small fw-semibold">Total Pendapatan</span>
            <h3 class="fw-bold mt-1 mb-0" style="color:#1E3A8A;">Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Antrean Servis Terbaru</h6>
        @if(Route::has('service-orders.index'))
            <a href="{{ route('service-orders.index') }}" class="btn btn-sm text-white fw-semibold" style="background-color:#F97316;">
                Kelola Tiket Servis
            </a>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Kendaraan</th>
                        <th>Pelanggan</th>
                        <th>Mekanik</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->ticket_code }}</td>
                            <td>{{ $order->plate_number }} ({{ $order->motor_model }})</td>
                            <td>{{ $order->customer->name ?? '-' }}</td>
                            <td>{{ $order->mechanic->name ?? '-' }}</td>
                            <td>Rp {{ number_format($order->total_cost, 0, ',', '.') }}</td>
                            <td><span class="badge bg-secondary text-uppercase">{{ $order->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi tiket servis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection