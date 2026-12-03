{{--
    Field form mekanik (dipakai modal Tambah & Edit).
    $p   : prefix id ('create' | 'edit')
    $old : true bila form ini yang baru gagal validasi -> pakai old() untuk mengisi ulang input
--}}
@php
    $val = fn (string $key, $default = '') => $old ? old($key, $default) : $default;
    $currentSpec = $val('specialization', 'Umum');
    $currentActive = (string) $val('is_active', '1');
    $specIcons = ['Mesin' => 'bi-sliders', 'Kelistrikan' => 'bi-lightning-charge-fill', 'CVT' => 'bi-arrow-repeat', 'Umum' => 'bi-tools'];
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="{{ $p }}-name" class="form-label small fw-semibold">Nama Lengkap Mekanik <span class="text-danger">*</span></label>
        <input type="text" id="{{ $p }}-name" name="name" value="{{ $val('name') }}" maxlength="100" required
               class="form-control bg-light border-0 @if($old && $errors->has('name')) is-invalid @endif" placeholder="cth. Hendra Setiawan">
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-position" class="form-label small fw-semibold">Jabatan Mekanik <span class="text-danger">*</span></label>
        <input type="text" id="{{ $p }}-position" name="position" value="{{ $val('position') }}" maxlength="50" required list="{{ $p }}-position-list"
               class="form-control bg-light border-0 @if($old && $errors->has('position')) is-invalid @endif" placeholder="cth. Mekanik Senior">
        <datalist id="{{ $p }}-position-list">
            <option value="Kepala Mekanik"></option>
            <option value="Mekanik Senior"></option>
            <option value="Mekanik"></option>
            <option value="Mekanik Junior"></option>
        </datalist>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-pit" class="form-label small fw-semibold">Alokasi Pit Kerja (Stasiun Aktif)</label>
        <input type="text" id="{{ $p }}-pit" name="pit" value="{{ $val('pit') }}" maxlength="20" list="{{ $p }}-pit-list"
               class="form-control bg-light border-0 @if($old && $errors->has('pit')) is-invalid @endif" placeholder="cth. Pit 1 (boleh kosong)">
        <datalist id="{{ $p }}-pit-list">
            @foreach(range(1, 6) as $n)
                <option value="Pit {{ $n }}"></option>
            @endforeach
        </datalist>
    </div>

    <div class="col-md-6">
        <label for="{{ $p }}-phone" class="form-label small fw-semibold">Nomor Kontak / WhatsApp <span class="text-danger">*</span></label>
        <input type="text" id="{{ $p }}-phone" name="phone" value="{{ $val('phone') }}" inputmode="numeric" maxlength="15" required
               class="form-control bg-light border-0 @if($old && $errors->has('phone')) is-invalid @endif" placeholder="cth. 081298457211">
        <div class="form-text">Hanya angka, 10–15 digit.</div>
    </div>

    <div class="col-12">
        <label class="form-label small fw-semibold d-block">Keahlian Spesialisasi <span class="text-danger">*</span></label>
        <div class="d-flex flex-wrap gap-2">
            @foreach($specializations as $spec)
                <input type="radio" class="btn-check" name="specialization" id="{{ $p }}-spec-{{ $spec }}" value="{{ $spec }}" autocomplete="off" @checked($currentSpec === $spec) required>
                <label class="btn btn-sm rounded-pill fw-semibold btn-outline-primary" for="{{ $p }}-spec-{{ $spec }}">
                    <i class="bi {{ $specIcons[$spec] ?? 'bi-tools' }} me-1"></i>{{ $spec }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="col-12">
        <label class="form-label small fw-semibold d-block">Status Keaktifan Kerja</label>
        <div class="row g-2">
            <div class="col-sm-6">
                <input type="radio" class="btn-check" name="is_active" id="{{ $p }}-active-1" value="1" autocomplete="off" @checked($currentActive === '1')>
                <label class="btn btn-outline-success w-100 text-start fw-semibold" for="{{ $p }}-active-1"><i class="bi bi-circle-fill me-2" style="font-size:.5rem;"></i>Aktif Bekerja</label>
            </div>
            <div class="col-sm-6">
                <input type="radio" class="btn-check" name="is_active" id="{{ $p }}-active-0" value="0" autocomplete="off" @checked($currentActive === '0')>
                <label class="btn btn-outline-secondary w-100 text-start fw-semibold" for="{{ $p }}-active-0"><i class="bi bi-circle-fill me-2" style="font-size:.5rem;"></i>Nonaktif / Cuti</label>
            </div>
        </div>
    </div>
</div>
