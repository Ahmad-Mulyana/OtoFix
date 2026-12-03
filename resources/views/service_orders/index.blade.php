@extends('layouts.app')

@section('title', 'Tiket Servis - OtoFix')
@section('breadcrumb', 'Tiket Servis')

@section('content')
@php
    $statusBadge = [
        'antri'      => ['label' => 'Antri',      'class' => 'bg-warning-subtle text-warning-emphasis',     'icon' => 'bi-circle-fill'],
        'dikerjakan' => ['label' => 'Dikerjakan', 'class' => 'bg-primary-subtle text-primary-emphasis',     'icon' => 'bi-circle-fill'],
        'selesai'    => ['label' => 'Selesai',    'class' => 'bg-success-subtle text-success-emphasis',     'icon' => 'bi-check-circle'],
        'diambil'    => ['label' => 'Diambil',    'class' => 'bg-secondary-subtle text-secondary-emphasis', 'icon' => 'bi-bag-check'],
    ];
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $formKind = old('_form'); // 'create' | 'edit'
    $isFiltering = request()->filled('search') || request()->filled('status');
@endphp

{{-- ===== Judul ===== --}}
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex align-items-center gap-3">
        <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#E0E7FF;color:#1E3A8A;"><i class="bi bi-receipt fs-5"></i></span>
        <h4 class="fw-bold mb-0" style="color:#1E3A8A;">Manajemen Tiket Servis</h4>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    {{-- ===== Filter bar ===== --}}
    <div class="card-body p-4 pb-2">
        <form method="GET" action="{{ route('service-orders.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-0" placeholder="Cari No. Polisi, Kode Tiket, atau Nama Pelanggan...">
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-sliders"></i></span>
                    <select name="status" class="form-select bg-light border-0" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-6 col-lg-4 d-flex gap-2 justify-content-lg-end">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search me-1"></i>Cari</button>
                @if($isFiltering)
                    <a href="{{ route('service-orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i>Reset</a>
                @endif
                <button type="button" class="btn text-white fw-semibold px-3 ms-lg-2" style="background-color:#1E3A8A;" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i>Tiket Baru
                </button>
            </div>
        </form>
    </div>

    {{-- ===== Error validasi ===== --}}
    @if($errors->any())
        <div class="px-4 pt-2">
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-0" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Tiket belum dapat disimpan:</div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        </div>
    @endif

    {{-- ===== Tabel ===== --}}
    <div class="card-body px-4 pt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small text-secondary text-uppercase" style="font-size:.7rem;letter-spacing:.04em;">
                        <th class="bg-light border-0">Kode Tiket</th>
                        <th class="bg-light border-0">Pelanggan &amp; Motor</th>
                        <th class="bg-light border-0">Mekanik &amp; Layanan</th>
                        <th class="bg-light border-0">Rincian Biaya</th>
                        <th class="bg-light border-0 text-center">Status</th>
                        <th class="bg-light border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceOrders as $order)
                        @php
                            $badge = $statusBadge[$order->status] ?? $statusBadge['antri'];
                            $jasa  = $order->total_cost - $order->additional_cost;
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="fw-bold small" style="color:#1E3A8A;">{{ $order->ticket_code }}</div>
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $order->service_date->format('d/m/Y') }}</small><br>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $order->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $order->customer->name ?? '-' }}</div>
                                <span class="badge fw-semibold me-1" style="background:#DBEAFE;color:#1E3A8A;">{{ $order->plate_number }}</span>
                                <small class="text-muted">{{ $order->motor_model }}</small>
                            </td>
                            <td>
                                <div class="small fw-semibold">
                                    <i class="bi bi-person-gear me-1" style="color:#F97316;"></i>{{ $order->mechanic->name ?? '-' }}
                                    @if($order->mechanic?->pit)
                                        <small class="text-muted fw-normal">({{ $order->mechanic->pit }})</small>
                                    @endif
                                    @if($order->mechanic && ! $order->mechanic->is_active)
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis fw-normal">Nonaktif</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $order->serviceType->name ?? '-' }}</small>
                            </td>
                            <td class="small text-nowrap">
                                <div class="text-muted">Jasa: <span class="text-dark">{{ $rp($jasa) }}</span> + Part: <span class="text-dark">{{ $rp($order->additional_cost) }}</span></div>
                                <div class="fw-bold" style="color:#1E3A8A;">Total: {{ $rp($order->total_cost) }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill fw-semibold {{ $badge['class'] }}">
                                    <i class="bi {{ $badge['icon'] }} me-1" @if($badge['icon'] === 'bi-circle-fill') style="font-size:.4rem;" @endif></i>{{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-edit" style="background:#E0E7FF;color:#1E3A8A;" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit"
                                    data-id="{{ $order->id }}"
                                    data-ticket="{{ $order->ticket_code }}"
                                    data-service-date="{{ $order->service_date->format('Y-m-d') }}"
                                    data-customer-id="{{ $order->customer_id }}"
                                    data-mechanic-id="{{ $order->mechanic_id }}"
                                    data-service-type-id="{{ $order->service_type_id }}"
                                    data-plate-number="{{ $order->plate_number }}"
                                    data-motor-model="{{ $order->motor_model }}"
                                    data-complaint="{{ $order->complaint }}"
                                    data-additional-cost="{{ $order->additional_cost }}"
                                    data-status="{{ $order->status }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-hapus" style="background:#FEE2E2;color:#B91C1C;" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#modalHapus"
                                    data-id="{{ $order->id }}"
                                    data-ticket="{{ $order->ticket_code }}"
                                    data-plate-number="{{ $order->plate_number }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                {{ $isFiltering ? 'Tidak ada tiket yang cocok dengan pencarian/filter.' : 'Belum ada tiket servis.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <small class="text-muted">
                @if($serviceOrders->total() > 0)
                    Menampilkan <strong>{{ $serviceOrders->firstItem() }} - {{ $serviceOrders->lastItem() }}</strong> dari <strong>{{ $serviceOrders->total() }}</strong> Tiket Servis
                @endif
            </small>
            {{ $serviceOrders->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- ===== Modal Tambah ===== --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="{{ route('service-orders.store') }}" class="modal-content border-0 rounded-4 shadow" data-calc-form>
            @csrf
            <input type="hidden" name="_form" value="create">
            <div class="modal-header border-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;"><i class="bi bi-receipt fs-5"></i></span>
                    <h5 class="modal-title fw-bold" id="modalTambahLabel">Form Input Tiket Servis</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                @include('service_orders._fields', ['p' => 'create', 'old' => $formKind === 'create', 'mechanics' => $activeMechanics])
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn fw-semibold" style="background:#E0E7FF;color:#1E3A8A;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-save me-1"></i>Simpan Tiket</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Edit (diisi dinamis lewat JS) ===== --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" id="formEdit" action="{{ url('service-orders') }}" class="modal-content border-0 rounded-4 shadow" data-calc-form>
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_edit_id" id="edit-id" value="{{ $formKind === 'edit' ? old('_edit_id') : '' }}">
            <input type="hidden" name="_edit_ticket" id="edit-ticket-hidden" value="{{ $formKind === 'edit' ? old('_edit_ticket') : '' }}">
            <div class="modal-header border-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;"><i class="bi bi-receipt fs-5"></i></span>
                    <h5 class="modal-title fw-bold" id="modalEditLabel">Update Tiket Servis</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                @include('service_orders._fields', ['p' => 'edit', 'old' => $formKind === 'edit', 'mechanics' => $allMechanics])
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn fw-semibold" style="background:#E0E7FF;color:#1E3A8A;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-save me-1"></i>Simpan Tiket</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Konfirmasi Hapus ===== --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <form method="POST" id="formHapus" action="{{ url('service-orders') }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('DELETE')
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#FEE2E2;color:#B91C1C;"><i class="bi bi-exclamation-triangle fs-4"></i></span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <h5 class="fw-bold" id="modalHapusLabel">Hapus Data Tiket?</h5>
                <p class="text-muted small mb-0">
                    Apakah Anda yakin ingin menghapus tiket <strong id="hapus-ticket" class="text-dark"></strong>
                    (No. Polisi <strong id="hapus-plate" class="text-dark"></strong>) dari sistem bengkel OtoFix? Tindakan ini tidak dapat dibatalkan.
                </p>
                <hr class="my-3">
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold px-3" style="background-color:#B91C1C;"><i class="bi bi-trash me-1"></i>Ya, Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl  = @json(url('service-orders'));
    const editForm = document.getElementById('formEdit');
    const rupiah   = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    // Live preview: total = base_price (layanan terpilih) + biaya tambahan
    function calc(form) {
        const opt   = form.querySelector('.js-service-type').selectedOptions[0];
        const base  = parseInt(opt ? opt.dataset.price : 0, 10) || 0;
        const extra = Math.max(parseInt(form.querySelector('.js-additional').value, 10) || 0, 0);
        form.querySelector('.js-total').textContent = rupiah(base + extra);
    }
    document.querySelectorAll('form[data-calc-form]').forEach(function (form) {
        form.querySelector('.js-service-type').addEventListener('change', () => calc(form));
        form.querySelector('.js-additional').addEventListener('input', () => calc(form));
        calc(form);
    });

    // Isi form Edit
    function fillEdit(d) {
        editForm.action = baseUrl + '/' + d.id;
        document.getElementById('edit-id').value = d.id;
        document.getElementById('edit-ticket-hidden').value = d.ticket;
        document.getElementById('edit-ticket').value = d.ticket;
        document.getElementById('edit-service_date').value = d.serviceDate;
        document.getElementById('edit-customer_id').value = d.customerId;
        document.getElementById('edit-mechanic_id').value = d.mechanicId;
        document.getElementById('edit-service_type_id').value = d.serviceTypeId;
        document.getElementById('edit-plate_number').value = d.plateNumber;
        document.getElementById('edit-motor_model').value = d.motorModel;
        document.getElementById('edit-complaint').value = d.complaint;
        document.getElementById('edit-additional_cost').value = d.additionalCost;
        document.getElementById('edit-status').value = d.status;
        calc(editForm);
    }

    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', () => fillEdit(btn.dataset));
    });

    document.querySelectorAll('.btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formHapus').action = baseUrl + '/' + btn.dataset.id;
            document.getElementById('hapus-ticket').textContent = btn.dataset.ticket;
            document.getElementById('hapus-plate').textContent = btn.dataset.plateNumber;
        });
    });

    // Validasi gagal -> buka ulang modal terkait
    @if($errors->any() && $formKind === 'create')
        new bootstrap.Modal(document.getElementById('modalTambah')).show();
    @elseif($errors->any() && $formKind === 'edit' && old('_edit_id'))
        editForm.action = baseUrl + '/' + @json(old('_edit_id'));
        document.getElementById('edit-ticket').value = @json(old('_edit_ticket'));
        calc(editForm);
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    @endif
});
</script>
@endpush
