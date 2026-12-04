@extends('layouts.app')

@section('title', 'Data Pelanggan - OtoFix')
@section('breadcrumb', 'Data Pelanggan')

@push('styles')
<style>
    .otofix-filter-group {
        display: flex; flex-wrap: nowrap; align-items: center;
        background-color: #F1F5F9; border: 1px solid #CBD5E1; border-radius: .65rem;
        overflow: hidden; height: 38px;
        transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
    }
    .otofix-filter-group:focus-within {
        background-color: #fff; border-color: #1E3A8A; box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
    }
    .otofix-filter-group .input-group-text,
    .otofix-filter-group .form-control {
        background-color: transparent !important; border: 0 !important;
        box-shadow: none !important; font-size: .875rem; height: 100%;
    }
    .otofix-filter-group .input-group-text { color: #64748B; padding: 0 .45rem 0 .8rem; }
    .otofix-filter-group .form-control { padding-left: .25rem; min-width: 0; }
    .btn-filter { height: 38px; border-radius: .65rem; font-size: .875rem; display: inline-flex; align-items: center; }
    .filter-search { width: 100%; }
    @media (min-width: 768px) { .filter-search { width: 320px; } }
</style>
@endpush

@section('content')
@php
    $formKind    = old('_form'); // 'create' | 'edit'
    $isFiltering = request()->filled('search');
@endphp

{{-- ===== Judul ===== --}}
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex align-items-center gap-3">
        <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#E0E7FF;color:#1E3A8A;">
            <i class="bi bi-people fs-5"></i>
        </span>
        <h4 class="fw-bold mb-0" style="color:#1E3A8A;">Manajemen Data Pelanggan</h4>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    {{-- ===== Filter Bar ===== --}}
    <div class="card-body p-4 pb-2">
        <form action="{{ route('customers.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="otofix-filter-group filter-search">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama, no. HP, atau kota...">
            </div>

            <button type="submit" class="btn btn-outline-primary btn-filter px-3">
                <i class="bi bi-search me-1"></i>Cari
            </button>

            @if($isFiltering)
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-filter px-3">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
            @endif

            <button type="button" class="btn text-white fw-semibold btn-filter px-3 ms-lg-auto" style="background-color:#1E3A8A;" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pelanggan
            </button>
        </form>
    </div>

    {{-- ===== Error Validasi ===== --}}
    @if($errors->any())
        <div class="px-4 pt-2">
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-0" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Data pelanggan belum dapat disimpan:</div>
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
                        <th class="bg-light border-0" width="55">No</th>
                        <th class="bg-light border-0">Nama Pelanggan</th>
                        <th class="bg-light border-0">Kontak</th>
                        <th class="bg-light border-0">Kota</th>
                        <th class="bg-light border-0">Alamat</th>
                        <th class="bg-light border-0 text-end" width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $index => $customer)
                        <tr>
                            <td class="small text-muted">{{ $customers->firstItem() + $index }}</td>
                            <td class="fw-semibold small">{{ $customer->name }}</td>
                            <td class="small text-nowrap">
                                <div><i class="bi bi-telephone me-1 text-muted"></i>{{ $customer->phone }}</div>
                                @if($customer->email)
                                    <small class="text-muted"><i class="bi bi-envelope me-1"></i>{{ $customer->email }}</small>
                                @endif
                            </td>
                            <td class="small">{{ $customer->city ?? '-' }}</td>
                            <td class="small text-muted">{{ $customer->address ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-edit" style="background:#E0E7FF;color:#1E3A8A;" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#editCustomerModal"
                                    data-id="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-phone="{{ $customer->phone }}"
                                    data-email="{{ $customer->email }}"
                                    data-city="{{ $customer->city }}"
                                    data-address="{{ $customer->address }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-hapus" style="background:#FEE2E2;color:#B91C1C;" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#deleteCustomerModal"
                                    data-id="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                {{ $isFiltering ? 'Tidak ada pelanggan yang cocok dengan pencarian.' : 'Belum ada data pelanggan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <small class="text-muted">
                @if($customers->total() > 0)
                    Menampilkan <strong>{{ $customers->firstItem() }} - {{ $customers->lastItem() }}</strong> dari <strong>{{ $customers->total() }}</strong> Pelanggan
                @endif
            </small>
            {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- ===== Modal Tambah Pelanggan ===== --}}
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('customers.store') }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <input type="hidden" name="_form" value="create">
            <div class="modal-header border-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;">
                        <i class="bi bi-person-plus fs-5"></i>
                    </span>
                    <h5 class="modal-title fw-bold" id="addCustomerLabel">Tambah Data Pelanggan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Pelanggan <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ $formKind === 'create' ? old('name') : '' }}" class="form-control" placeholder="Nama lengkap" maxlength="100" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ $formKind === 'create' ? old('phone') : '' }}" class="form-control" placeholder="081234567890" maxlength="15" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="email" name="email" value="{{ $formKind === 'create' ? old('email') : '' }}" class="form-control" placeholder="nama@email.com" maxlength="100">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kota <span class="text-danger">*</span></label>
                    <input type="text" name="city" value="{{ $formKind === 'create' ? old('city') : '' }}" class="form-control" placeholder="cth. Bandung" maxlength="100" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="address" rows="3" class="form-control" placeholder="Jl. Contoh No. 12..." required>{{ $formKind === 'create' ? old('address') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn fw-semibold" style="background:#E0E7FF;color:#1E3A8A;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Edit Pelanggan (Dinamis) ===== --}}
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ url('customers') }}" method="POST" id="formEditCustomer" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_edit_id" id="edit-id" value="{{ $formKind === 'edit' ? old('_edit_id') : '' }}">
            <div class="modal-header border-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </span>
                    <h5 class="modal-title fw-bold" id="editCustomerLabel">Edit Data Pelanggan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Pelanggan <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="edit-name" value="{{ $formKind === 'edit' ? old('name') : '' }}" class="form-control" maxlength="100" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="edit-phone" value="{{ $formKind === 'edit' ? old('phone') : '' }}" class="form-control" maxlength="15" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold small">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="email" name="email" id="edit-email" value="{{ $formKind === 'edit' ? old('email') : '' }}" class="form-control" maxlength="100">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kota <span class="text-danger">*</span></label>
                    <input type="text" name="city" id="edit-city" value="{{ $formKind === 'edit' ? old('city') : '' }}" class="form-control" maxlength="100" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="address" id="edit-address" rows="3" class="form-control" required>{{ $formKind === 'edit' ? old('address') : '' }}</textarea>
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
<div class="modal fade" id="deleteCustomerModal" tabindex="-1" aria-labelledby="deleteCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <form action="{{ url('customers') }}" method="POST" id="formDeleteCustomer" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('DELETE')
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#FEE2E2;color:#B91C1C;">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <h5 class="fw-bold" id="deleteCustomerLabel">Hapus Data Pelanggan?</h5>
                <p class="text-muted small mb-0">
                    Apakah Anda yakin ingin menghapus data pelanggan <strong id="hapus-name" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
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
    const baseUrl  = @json(url('customers'));
    const editForm = document.getElementById('formEditCustomer');

    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = btn.dataset;
            editForm.action = baseUrl + '/' + d.id;
            document.getElementById('edit-id').value      = d.id;
            document.getElementById('edit-name').value    = d.name || '';
            document.getElementById('edit-phone').value   = d.phone || '';
            document.getElementById('edit-email').value   = d.email || '';
            document.getElementById('edit-city').value    = d.city || '';
            document.getElementById('edit-address').value = d.address || '';
        });
    });

    document.querySelectorAll('.btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formDeleteCustomer').action = baseUrl + '/' + btn.dataset.id;
            document.getElementById('hapus-name').textContent    = btn.dataset.name;
        });
    });

    @if($errors->any() && $formKind === 'create')
        new bootstrap.Modal(document.getElementById('addCustomerModal')).show();
    @elseif($errors->any() && $formKind === 'edit' && old('_edit_id'))
        editForm.action = baseUrl + '/' + @json(old('_edit_id'));
        new bootstrap.Modal(document.getElementById('editCustomerModal')).show();
    @endif
});
</script>
@endpush