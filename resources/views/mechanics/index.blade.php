@extends('layouts.app')

@section('title', 'Data Mekanik - OtoFix')
@section('breadcrumb', 'Data Mekanik')

@section('content')
@php
    $specBadge = [
        'Mesin'       => ['class' => 'bg-primary-subtle text-primary-emphasis',   'icon' => 'bi-sliders'],
        'Kelistrikan' => ['class' => 'bg-warning-subtle text-warning-emphasis',   'icon' => 'bi-lightning-charge-fill'],
        'CVT'         => ['class' => 'bg-info-subtle text-info-emphasis',         'icon' => 'bi-arrow-repeat'],
        'Umum'        => ['class' => 'bg-secondary-subtle text-secondary-emphasis', 'icon' => 'bi-tools'],
    ];
    $avatarColors = ['#E0E7FF|#1E3A8A', '#FEF3C7|#B45309', '#DCFCE7|#15803D', '#CFFAFE|#0E7490', '#FCE7F3|#9D174D'];
    $formKind = old('_form'); // 'create' | 'edit' (untuk membuka ulang modal saat validasi gagal)
@endphp

<div class="card border-0 shadow-sm rounded-4">
    {{-- ===== Header ===== --}}
    {{-- ===== Judul (Kotak Sendiri) ===== --}}
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex align-items-center gap-3">
        <span class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#E0E7FF;color:#1E3A8A;">
            <i class="bi bi-person-gear fs-5"></i>
        </span>
        <div>
            <h4 class="fw-bold mb-0" style="color:#1E3A8A;">Daftar Mekanik Bengkel</h4>
            <small class="text-muted">Kelola mekanik tugas dan spesialisasi teknis</small>
        </div>
    </div>
</div>

{{-- ===== Card Utama (Filter + Tabel) ===== --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 pb-2">
        <form method="GET" action="{{ route('mechanics.index') }}" class="d-flex flex-wrap align-items-center gap-2">
            <div class="input-group" style="max-width: 260px;">
                <span class="input-group-text bg-transparent border-0 ps-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control rounded-3"
                    placeholder="Cari nama, pit, spesialisasi...">
            </div>

            <div class="input-group" style="max-width: 210px;">
                <span class="input-group-text bg-transparent border-0 text-muted">
                    <i class="bi bi-sliders"></i>
                </span>
                <select name="is_active" class="form-select rounded-3" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                    <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                </select>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                <button type="submit" class="btn btn-outline-primary rounded-3">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if(request()->filled('search') || request()->filled('is_active'))
                    <a href="{{ route('mechanics.index') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                @endif
                <button type="button" class="btn text-white fw-semibold px-3 rounded-3" style="background-color:#1E3A8A;" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Mekanik
                </button>
            </div>
        </form>
    </div>

    {{-- ===== Error validasi ===== --}}
    @if($errors->any())
        <div class="px-4 pt-2">
            <div class="alert alert-danger alert-dismissible fade show border-0 mb-0" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Data belum dapat disimpan:</div>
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
                        <th class="bg-light border-0 text-center">No</th>
                        <th class="bg-light border-0">Nama Mekanik</th>
                        <th class="bg-light border-0">Pit</th>
                        <th class="bg-light border-0">Jabatan</th>
                        <th class="bg-light border-0">Spesialisasi</th>
                        <th class="bg-light border-0">No. HP</th>
                        <th class="bg-light border-0">Status</th>
                        <th class="bg-light border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mechanics as $mechanic)
                        @php
                            $spec = $specBadge[$mechanic->specialization] ?? $specBadge['Umum'];
                            [$avBg, $avFg] = explode('|', $avatarColors[$loop->index % count($avatarColors)]);
                            $initials = collect(preg_split('/\s+/', trim($mechanic->name)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-semibold">{{ $mechanics->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold small flex-shrink-0" style="width:36px;height:36px;background:{{ $avBg }};color:{{ $avFg }};">{{ $initials }}</span>
                                    <span class="fw-semibold">{{ $mechanic->name }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $mechanic->pit ?: '-' }}</td>
                            <td class="small">{{ $mechanic->position }}</td>
                            <td>
                                <span class="badge rounded-pill fw-semibold {{ $spec['class'] }}"><i class="bi {{ $spec['icon'] }} me-1"></i>{{ $mechanic->specialization }}</span>
                            </td>
                            <td class="small fw-semibold text-nowrap">{{ $mechanic->phone }}</td>
                            <td>
                                @if($mechanic->is_active)
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis"><i class="bi bi-circle-fill me-1" style="font-size:.4rem;"></i>Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis"><i class="bi bi-circle-fill me-1" style="font-size:.4rem;"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-edit" style="background:#E0E7FF;color:#1E3A8A;" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit"
                                    data-id="{{ $mechanic->id }}"
                                    data-name="{{ $mechanic->name }}"
                                    data-pit="{{ $mechanic->pit }}"
                                    data-position="{{ $mechanic->position }}"
                                    data-specialization="{{ $mechanic->specialization }}"
                                    data-phone="{{ $mechanic->phone }}"
                                    data-is-active="{{ $mechanic->is_active ? 1 : 0 }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-hapus" style="background:#FEE2E2;color:#B91C1C;" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#modalHapus"
                                    data-id="{{ $mechanic->id }}"
                                    data-name="{{ $mechanic->name }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-person-x fs-3 d-block mb-1"></i>
                                @if(request()->filled('search') || request()->filled('is_active'))
                                    Tidak ada mekanik yang cocok dengan pencarian.
                                @else
                                    Belum ada data mekanik.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <small class="text-muted">
                @if($mechanics->total() > 0)
                    Menampilkan <strong>{{ $mechanics->firstItem() }} - {{ $mechanics->lastItem() }}</strong> dari <strong>{{ $mechanics->total() }}</strong> Mekanik Bengkel
                @endif
            </small>
            {{ $mechanics->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- ===== Modal Tambah ===== --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('mechanics.store') }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <input type="hidden" name="_form" value="create">
            <div class="modal-header border-0 px-4 pt-4" style="background:#F8FAFF;">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;"><i class="bi bi-person-gear fs-5"></i></span>
                    <h5 class="modal-title fw-bold" id="modalTambahLabel">Formulir Tambah Mekanik Baru</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                @include('mechanics._fields', ['p' => 'create', 'old' => $formKind === 'create'])
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-person-plus me-1"></i>Simpan Data Mekanik</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Edit (diisi dinamis lewat JS) ===== --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" id="formEdit" action="{{ url('mechanics') }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_edit_id" id="edit-id" value="{{ $formKind === 'edit' ? old('_edit_id') : '' }}">
            <div class="modal-header border-0 px-4 pt-4" style="background:#F8FAFF;">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;background:#1E3A8A;"><i class="bi bi-pencil-square fs-5"></i></span>
                    <h5 class="modal-title fw-bold" id="modalEditLabel">Edit Data Mekanik</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4">
                @include('mechanics._fields', ['p' => 'edit', 'old' => $formKind === 'edit'])
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background-color:#1E3A8A;"><i class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Konfirmasi Hapus ===== --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <form method="POST" id="formHapus" action="{{ url('mechanics') }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            @method('DELETE')
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#FEE2E2;color:#B91C1C;"><i class="bi bi-exclamation-triangle fs-4"></i></span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <h5 class="fw-bold" id="modalHapusLabel">Hapus Data Mekanik?</h5>
                <p class="text-muted small mb-0">
                    Apakah Anda yakin ingin menghapus data mekanik <strong id="hapus-nama" class="text-dark"></strong> dari sistem bengkel OtoFix? Tindakan ini tidak dapat dibatalkan.
                </p>
                <p class="text-muted small mt-2 mb-0">Mekanik yang sudah pernah menangani servis tidak dapat dihapus; ubah statusnya menjadi Nonaktif.</p>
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
    const baseUrl = @json(url('mechanics'));
    const editForm = document.getElementById('formEdit');

    // Isi form Edit dari objek data
    function fillEdit(d) {
        editForm.action = baseUrl + '/' + d.id;
        document.getElementById('edit-id').value = d.id;
        document.getElementById('edit-name').value = d.name ?? '';
        document.getElementById('edit-pit').value = d.pit ?? '';
        document.getElementById('edit-position').value = d.position ?? '';
        document.getElementById('edit-phone').value = d.phone ?? '';
        const spec = editForm.querySelector('input[name="specialization"][value="' + d.specialization + '"]');
        if (spec) spec.checked = true;
        const act = editForm.querySelector('input[name="is_active"][value="' + (String(d.isActive) === '1' ? 1 : 0) + '"]');
        if (act) act.checked = true;
    }

    // Tombol Edit -> isi modal dari data-* baris
    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = btn.dataset;
            fillEdit({ id: d.id, name: d.name, pit: d.pit, position: d.position,
                       specialization: d.specialization, phone: d.phone, isActive: d.isActive });
        });
    });

    // Tombol Hapus -> isi nama & action modal
    document.querySelectorAll('.btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formHapus').action = baseUrl + '/' + btn.dataset.id;
            document.getElementById('hapus-nama').textContent = btn.dataset.name;
        });
    });

    // Validasi gagal -> buka ulang modal terkait
    @if($errors->any() && $formKind === 'create')
        new bootstrap.Modal(document.getElementById('modalTambah')).show();
    @elseif($errors->any() && $formKind === 'edit' && old('_edit_id'))
        editForm.action = baseUrl + '/' + @json(old('_edit_id'));
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    @endif
});
</script>
@endpush
