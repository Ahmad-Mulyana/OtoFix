@extends('layouts.app')

@section('title', 'Jenis Layanan - OtoFix')
@section('page-title', 'Master Data Jenis Layanan')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Katalog Paket & Tarif Layanan</h6>
        <button type="button" class="btn btn-sm text-white fw-semibold" style="background-color:#F97316;" data-bs-toggle="modal" data-bs-target="#addServiceTypeModal">
            + Tambah Layanan
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Paket Servis</th>
                        <th>Tarif Dasar</th>
                        <th>Estimasi Durasi</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceTypes as $index => $service)
                        <tr>
                            <td>{{ $serviceTypes->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $service->name }}</td>
                            <td>Rp {{ number_format($service->base_price, 0, ',', '.') }}</td>
                            <td>{{ $service->estimated_minutes }} Menit</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editServiceModal{{ $service->id }}">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteServiceModal{{ $service->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data jenis layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $serviceTypes->links() }}</div>
    </div>
</div>

<!-- Pop-up Modal Tambah Layanan -->
<div class="modal fade" id="addServiceTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('service-types.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Jenis Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Paket Servis</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Servis Ringan" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tarif Dasar (Rp)</label>
                    <input type="number" name="base_price" min="0" class="form-control" placeholder="65000" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold small">Estimasi Durasi (Menit)</label>
                    <input type="number" name="estimated_minutes" min="5" value="30" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white" style="background-color:#1E3A8A;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Pop-up Modal Edit & Konfirmasi Hapus per Baris -->
@foreach($serviceTypes as $service)
    <!-- Modal Edit -->
    <div class="modal fade" id="editServiceModal{{ $service->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('service-types.update', $service->id) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Jenis Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Paket Servis</label>
                        <input type="text" name="name" value="{{ $service->name }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tarif Dasar (Rp)</label>
                        <input type="number" name="base_price" min="0" value="{{ $service->base_price }}" class="form-control" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Estimasi Durasi (Menit)</label>
                        <input type="number" name="estimated_minutes" min="5" value="{{ $service->estimated_minutes }}" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white" style="background-color:#1E3A8A;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteServiceModal{{ $service->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('service-types.destroy', $service->id) }}" method="POST" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus paket layanan <strong>{{ $service->name }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection