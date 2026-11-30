@extends('layouts.app')

@section('title', 'Data Pelanggan - OtoFix')
@section('page-title', 'Manajemen Data Pelanggan')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0">Daftar Pelanggan Terdaftar</h6>
        <div class="d-flex gap-2">
            <form action="{{ route('customers.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama atau no. HP...">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
            </form>
            <button type="button" class="btn btn-sm text-white fw-semibold" style="background-color:#1E3A8A;" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                + Tambah Pelanggan
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor HP / WhatsApp</th>
                        <th>Alamat</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $index => $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->address ?? '-' }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editCustomerModal{{ $customer->id }}">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteCustomerModal{{ $customer->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $customers->withQueryString()->links() }}</div>
    </div>
</div>

<!-- Pop-up Modal Tambah Pelanggan -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('customers.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Data Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Pelanggan</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="081234567890" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold small">Alamat</label>
                    <textarea name="address" rows="3" class="form-control" placeholder="Alamat domisili"></textarea>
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
@foreach($customers as $customer)
    <!-- Modal Edit -->
    <div class="modal fade" id="editCustomerModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Data Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Pelanggan</label>
                        <input type="text" name="name" value="{{ $customer->name }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ $customer->phone }}" class="form-control" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Alamat</label>
                        <textarea name="address" rows="3" class="form-control">{{ $customer->address }}</textarea>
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
    <div class="modal fade" id="deleteCustomerModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus data pelanggan <strong>{{ $customer->name }}</strong>?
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