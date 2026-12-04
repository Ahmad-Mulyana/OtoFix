@extends('layouts.app')

@section('title', 'Jenis Layanan - OtoFix')
@section('breadcrumb', 'Jenis Layanan')

@section('content')
@php
    $formKind = old('_form'); // 'create' | 'edit'
@endphp

{{-- ===== Judul (Kotak Sendiri) ===== --}}
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex align-items-center gap-3">
        <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#E0E7FF;color:#1E3A8A;">
            <i class="bi bi-gear fs-5"></i>
        </span>
        <div>
            <h4 class="fw-bold mb-0" style="color:#1E3A8A;">Master Data Jenis Layanan</h4>
            <small class="text-muted">Katalog paket servis, tarif dasar, dan estimasi pengerjaan</small>
        </div>
    </div>
</div>

{{-- ===== Card Utama (Filter + Tabel) ===== --}}
<div class="card border-0 shadow-sm rounded-4">
    {{-- ===== Filter Bar ===== --}}
    <div class="card-body p-4 pb-2">
        <form id="serviceSearchForm" class="d-flex flex-wrap align-items-center gap-2">
            <div class="input-group" style="max-width: 280px;">
                <span class="input-group-text bg-transparent border-0 ps-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="serviceSearchInput"
                       class="form-control rounded-3"
                       placeholder="Cari nama paket servis...">
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                <button type="submit" class="btn btn-outline-primary rounded-3">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <button type="button" id="serviceSearchReset" class="btn btn-outline-secondary rounded-3 d-none">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
                <button type="button" class="btn text-white fw-semibold px-3 rounded-3" style="background-color:#1E3A8A;" data-bs-toggle="modal" data-bs-target="#addServiceTypeModal">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
                </button>
            </div>
        </form>
    </div>

    {{-- ===== Error Validasi ===== --}}
    @if($errors->any())
        <div class="px-4 pt-2">
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-0" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Data layanan belum dapat disimpan:</div>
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
            <table class="table table-hover align-middle mb-0" id="serviceTable">
                <thead>
                    <tr class="small text-secondary text-uppercase" style="font-size:.7rem;letter-spacing:.04em;">
                        <th class="bg-light border-0" width="55">No</th>
                        <th class="bg-light border-0">Nama Paket Servis</th>
                        <th class="bg-light border-0">Tarif Dasar</th>
                        <th class="bg-light border-0">Estimasi Durasi</th>
                        <th class="bg-light border-0 text-end" width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceTypes as $index => $service)
                        <tr class="service-row" data-name="{{ strtolower($service->name) }}">
                            <td class="small text-muted">{{ $serviceTypes->firstItem() + $index }}</td>
                            <td class="fw-semibold small">{{ $service->name }}</td>
                            <td class="small fw-bold text-nowrap" style="color:#1E3A8A;">
                                Rp {{ number_format($service->base_price, 0, ',', '.') }}
                            </td>
                            <td class="small text-nowrap">
                                <span class="badge rounded-pill fw-semibold bg-primary-subtle text-primary-emphasis">
                                    <i class="bi bi-clock me-1"></i>{{ $service->estimated_minutes }} Menit
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-edit" style="background:#E0E7FF;color:#1E3A8A;" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#editServiceModal"
                                    data-id="{{ $service->id }}"
                                    data-name="{{ $service->name }}"
                                    data-base-price="{{ $service->base_price }}"
                                    data-estimated-minutes="{{ $service->estimated_minutes }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-hapus" style="background:#FEE2E2;color:#B91C1C;" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#deleteServiceModal"
                                    data-id="{{ $service->id }}"
                                    data-name="{{ $service->name }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>Belum ada data jenis layanan.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="serviceEmptySearch" class="d-none">
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-search fs-3 d-block mb-1"></i>Tidak ada jenis layanan yang cocok dengan pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <small class="text-muted">
                @if($serviceTypes->total() > 0)
                    Menampilkan <strong>{{ $serviceTypes->firstItem() }} - {{ $serviceTypes->lastItem() }}</strong> dari <strong>{{ $serviceTypes->total() }}</strong> Jenis Layanan
                @endif
            </small>
            {{ $serviceTypes->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- ===== Modal Tambah Layanan ===== --}}
<div class="modal fade" id="addServiceTypeModal" tabindex="-1" aria-labelledby="addServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('service-types.store') }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <input type="hidden" name="_form" value="create">
            <div class="modal-header border-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;">
                        <i class="bi bi-gear fs-5"></i>
                    </span>
                    <h5 class="modal-title fw-bold" id="addServiceLabel">Tambah Jenis Layanan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Paket Servis <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ $formKind === 'create' ? old('name') : '' }}" class="form-control" placeholder="Contoh: Servis Ringan" required>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Tarif Dasar (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="base_price" min="0" value="{{ $formKind === 'create' ? old('base_price') : '' }}" class="form-control" placeholder="65000" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Estimasi Durasi (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_minutes" min="5" value="{{ $formKind === 'create' ? old('estimated_minutes', 30) : 30 }}" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn fw-semibold" style="background:#E0E7FF;color:#1E3A8A;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Edit Layanan (Dinamis) ===== --}}
<div class="modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ url('service-types') }}" method="POST" id="formEditService" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_edit_id" id="edit-id" value="{{ $formKind === 'edit' ? old('_edit_id') : '' }}">
            <div class="modal-header border-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <h5 class="modal-title fw-bold" id="editServiceLabel">Edit Jenis Layanan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Paket Servis <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="edit-name" value="{{ $formKind === 'edit' ? old('name') : '' }}" class="form-control" required>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Tarif Dasar (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="base_price" id="edit-base-price" min="0" value="{{ $formKind === 'edit' ? old('base_price') : '' }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Estimasi Durasi (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_minutes" id="edit-estimated-minutes" min="5" value="{{ $formKind === 'edit' ? old('estimated_minutes') : '' }}" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn fw-semibold" style="background:#E0E7FF;color:#1E3A8A;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Konfirmasi Hapus ===== --}}
<div class="modal fade" id="deleteServiceModal" tabindex="-1" aria-labelledby="deleteServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <form action="{{ url('service-types') }}" method="POST" id="formDeleteService" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('DELETE')
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#FEE2E2;color:#B91C1C;">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <h5 class="fw-bold" id="deleteServiceLabel">Hapus Jenis Layanan?</h5>
                <p class="text-muted small mb-0">
                    Apakah Anda yakin ingin menghapus paket layanan <strong id="hapus-name" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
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