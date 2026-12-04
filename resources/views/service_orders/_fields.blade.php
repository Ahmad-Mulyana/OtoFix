{{--
    Field form tiket servis (dipakai modal Tambah & Edit).
    $p    : prefix id ('create' | 'edit')
    $old  : true bila form ini yang baru gagal validasi -> isi ulang dengan old()
    $mechanics : daftar mekanik untuk dropdown (aktif saja untuk Tambah, semua untuk Edit)
--}}
@php
    $val = fn (string $key, $default = '') => $old ? old($key, $default) : $default;
    $bad = fn (string $key) => $old && $errors->has($key) ? 'is-invalid' : '';
    $cls = 'form-control bg-light border-0';
    $selCls = 'form-select bg-light border-0';
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small fw-semibold d-flex justify-content-between">
            <span>Kode Tiket (Otomatis)</span><span class="text-muted fw-normal">Generated System</span>
        </label>
        <div class="input-group">
            <span class="input-group-text border-0" style="background:#E8EEFF;"><i class="bi bi-lock"></i></span>
            <input type="text" id="{{ $p }}-ticket" class="form-control border-0 fw-bold" style="background:#E8EEFF;color:#1E3A8A;" readonly
                   value="{{ $p === 'create' ? 'Dibuat otomatis saat disimpan' : '' }}">
        </div>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-service_date" class="form-label small fw-semibold">Tanggal Servis <span class="text-danger">*</span></label>
        <input type="date" id="{{ $p }}-service_date" name="service_date" required
               value="{{ $val('service_date', $p === 'create' ? now()->format('Y-m-d') : '') }}" class="{{ $cls }} {{ $bad('service_date') }}">
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-customer_id" class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
        <select id="{{ $p }}-customer_id" name="customer_id" required class="{{ $selCls }} {{ $bad('customer_id') }}">
            <option value="">-- Pilih Pelanggan --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" @selected((string) $val('customer_id') === (string) $customer->id)>{{ $customer->name }} - {{ $customer->phone }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-mechanic_id" class="form-label small fw-semibold">
            {{ $p === 'create' ? 'Mekanik Aktif' : 'Mekanik' }} <span class="text-danger">*</span>
        </label>
        <select id="{{ $p }}-mechanic_id" name="mechanic_id" required class="{{ $selCls }} {{ $bad('mechanic_id') }}">
            <option value="">-- Pilih Mekanik --</option>
            @foreach($mechanics as $mechanic)
                <option value="{{ $mechanic->id }}" @selected((string) $val('mechanic_id') === (string) $mechanic->id)>
                    {{ $mechanic->name }} - Spesialis {{ $mechanic->specialization }}{{ $mechanic->pit ? ' (' . $mechanic->pit . ')' : '' }}{{ $mechanic->is_active ? '' : ' [Nonaktif]' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-plate_number" class="form-label small fw-semibold">Nomor Polisi <span class="text-danger">*</span></label>
        <input type="text" id="{{ $p }}-plate_number" name="plate_number" maxlength="15" required style="text-transform:uppercase;"
               value="{{ $val('plate_number') }}" class="{{ $cls }} fw-semibold {{ $bad('plate_number') }}" placeholder="cth. D 1234 ABC">
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-motor_model" class="form-label small fw-semibold">Tipe / Merek Motor <span class="text-danger">*</span></label>
        <input type="text" id="{{ $p }}-motor_model" name="motor_model" maxlength="100" required
               value="{{ $val('motor_model') }}" class="{{ $cls }} {{ $bad('motor_model') }}" placeholder="cth. Honda Vario 150">
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-service_type_id" class="form-label small fw-semibold">Jenis Layanan <span class="text-danger">*</span></label>
        <select id="{{ $p }}-service_type_id" name="service_type_id" required class="{{ $selCls }} {{ $bad('service_type_id') }} js-service-type">
            <option value="" data-price="0">-- Pilih Jenis Layanan --</option>
            @foreach($serviceTypes as $type)
                <option value="{{ $type->id }}" data-price="{{ $type->base_price }}" @selected((string) $val('service_type_id') === (string) $type->id)>
                    {{ $type->name }} - Rp {{ number_format($type->base_price, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-status" class="form-label small fw-semibold">Status Pengerjaan</label>
        <select id="{{ $p }}-status" name="status" class="{{ $selCls }} {{ $bad('status') }}">
            @foreach($statuses as $st)
                <option value="{{ $st }}" @selected($val('status', 'antri') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label for="{{ $p }}-complaint" class="form-label small fw-semibold d-flex justify-content-between">
            <span>Keluhan Kerusakan <span class="text-danger">*</span></span>
            <span class="text-muted fw-normal">Catatan pemeriksaan awal service advisor</span>
        </label>
        <textarea id="{{ $p }}-complaint" name="complaint" rows="3" required class="{{ $cls }} {{ $bad('complaint') }}"
                  placeholder="Tuliskan keluhan pelanggan...">{{ $val('complaint') }}</textarea>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-additional_cost" class="form-label small fw-semibold">Biaya Tambahan Suku Cadang (Rp)</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-0 text-muted">Rp</span>
            <input type="number" id="{{ $p }}-additional_cost" name="additional_cost" min="0" step="1" inputmode="numeric"
                   value="{{ $val('additional_cost', 0) }}" class="{{ $cls }} fw-semibold {{ $bad('additional_cost') }} js-additional">
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-semibold d-flex justify-content-between">
            <span>Estimasi Total Biaya (Rp)</span><span class="fw-semibold" style="color:#F97316;">Jasa + Suku Cadang</span>
        </label>
        <div class="rounded-3 px-3 py-2 d-flex justify-content-between align-items-center" style="background:#E0E9FF;">
            <span class="small fw-semibold" style="color:#1E3A8A;"><i class="bi bi-cash-stack me-1"></i>Kalkulasi Otomatis:</span>
            <span class="fs-5 fw-bold js-total" style="color:#1E3A8A;">Rp 0</span>
        </div>
    </div>
</div>
