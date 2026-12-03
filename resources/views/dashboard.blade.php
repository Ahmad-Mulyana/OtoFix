@extends('layouts.app')

@section('title', 'Dashboard - OtoFix')
@section('page-title', 'Dashboard Operasional')
@section('breadcrumb', 'Dashboard')

@section('content')
@php
    $statusBadge = [
        'antri'      => ['label' => 'Antri',       'class' => 'bg-warning-subtle text-warning-emphasis'],
        'dikerjakan' => ['label' => 'Dikerjakan',  'class' => 'bg-primary-subtle text-primary-emphasis'],
        'selesai'    => ['label' => 'Selesai',     'class' => 'bg-success-subtle text-success-emphasis'],
        'diambil'    => ['label' => 'Diambil',     'class' => 'bg-secondary-subtle text-secondary-emphasis'],
    ];
@endphp

{{-- ===== Kartu Metrik ===== --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small fw-medium text-secondary">Unit Antri</span>
                    <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#FEF3C7;color:#B45309;"><i class="bi bi-bicycle fs-5"></i></span>
                </div>
                <div class="mt-auto pt-4">
                    <div class="fs-2 fw-bold lh-1">{{ number_format($antri) }} <span class="fs-6 fw-semibold">Motor</span></div>
                    <small class="text-muted"><i class="bi bi-circle-fill me-1" style="font-size:.45rem;color:#F97316;"></i>Menunggu mekanik luang</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small fw-medium text-secondary">Sedang Dikerjakan</span>
                    <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#DBEAFE;color:#1E3A8A;"><i class="bi bi-wrench-adjustable fs-5"></i></span>
                </div>
                <div class="mt-auto pt-4">
                    <div class="fs-2 fw-bold lh-1">{{ number_format($dikerjakan) }} <span class="fs-6 fw-semibold">Motor</span></div>
                    <small class="text-muted"><i class="bi bi-circle-fill me-1" style="font-size:.45rem;color:#1E3A8A;"></i>Dalam proses perbaikan</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small fw-medium text-secondary">Servis Selesai</span>
                    <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#DCFCE7;color:#15803D;"><i class="bi bi-check-circle fs-5"></i></span>
                </div>
                <div class="mt-auto pt-4">
                    <div class="fs-2 fw-bold lh-1">{{ number_format($selesai) }} <span class="fs-6 fw-semibold">Motor</span></div>
                    <small class="text-muted"><i class="bi bi-circle-fill me-1" style="font-size:.45rem;color:#15803D;"></i>Siap diambil pemilik</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small fw-medium text-secondary">Total Pendapatan</span>
                    <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#E0E7FF;color:#1E3A8A;"><i class="bi bi-cash-stack fs-5"></i></span>
                </div>
                <div class="mt-auto pt-4">
                    <div class="fs-2 fw-bold lh-1 text-break">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
                    <small class="text-muted"><i class="bi bi-clock-history me-1"></i>Update hari ini ({{ now()->locale('id')->translatedFormat('d F Y') }})</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== Antrean Servis Terbaru ===== --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-0" style="color:#1E3A8A;">Antrean Servis Terbaru <i class="bi bi-arrow-repeat" style="color:#F97316;"></i></h5>
            <small class="text-muted">Monitoring pergerakan motor di pit servis</small>
        </div>
        <a href="{{ route('service-orders.index') }}" class="btn btn-sm text-white fw-semibold px-3" style="background-color:#F97316;">
            <i class="bi bi-plus-lg me-1"></i>Buat Tiket Servis
        </a>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small text-secondary text-uppercase" style="font-size:.7rem;letter-spacing:.04em;">
                        <th class="bg-light border-0">Kode Tiket</th>
                        <th class="bg-light border-0">Kendaraan</th>
                        <th class="bg-light border-0">Pelanggan</th>
                        <th class="bg-light border-0">Mekanik</th>
                        <th class="bg-light border-0 text-end">Total Biaya</th>
                        <th class="bg-light border-0 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        @php($badge = $statusBadge[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-secondary-subtle text-secondary-emphasis'])
                        <tr>
                            <td class="fw-bold small" style="color:#1E3A8A;">{{ $order->ticket_code }}</td>
                            <td>
                                <span class="badge fw-semibold me-1" style="background:#DBEAFE;color:#1E293B;">{{ $order->plate_number }}</span>
                                <small class="text-muted">{{ $order->motor_model }}</small>
                            </td>
                            <td class="small">{{ $order->customer->name ?? '-' }}</td>
                            <td class="small">
                                <i class="bi bi-circle-fill me-1 {{ $order->status === 'dikerjakan' ? 'text-primary' : 'text-secondary' }}" style="font-size:.45rem;"></i>{{ $order->mechanic->name ?? '-' }}
                            </td>
                            <td class="small fw-bold text-end text-nowrap">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill fw-semibold {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>Belum ada tiket servis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
