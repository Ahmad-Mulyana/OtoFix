@extends('layouts.app')

@section('title', 'Daftar Akun - OtoFix')

@push('styles')
<style>
    .auth-wrapper { min-height: calc(100vh - 3rem); display: flex; align-items: center; justify-content: center; }
    .auth-card {
        width: 100%; max-width: 480px; border-radius: 1.25rem;
        background: radial-gradient(circle at 100% 0%, rgba(249, 115, 22, 0.09) 0%, #ffffff 42%);
        box-shadow: 0 20px 50px rgba(30, 58, 138, 0.08);
    }
    .auth-brand-pill { background-color: #F1F5FF; border-radius: 999px; padding: .45rem 1.15rem .45rem .55rem; }
    .auth-brand-logo { width: 32px; height: 32px; object-fit: contain; border-radius: 8px; display: block; flex-shrink: 0; }
    .auth-tabs { background-color: #EBF1FF; border-radius: .75rem; padding: .28rem; }
    .auth-tab {
        flex: 1; text-align: center; padding: .55rem .75rem; border-radius: .6rem;
        font-size: .85rem; font-weight: 600; text-decoration: none; transition: all .15s ease;
    }
    .auth-tab.active { background-color: #0F2B70; color: #fff; box-shadow: 0 4px 12px rgba(15, 43, 112, 0.2); }
    .auth-tab:not(.active) { color: #475569; }
    .auth-tab:not(.active):hover { color: #0F2B70; }

    .auth-input-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: .65rem;
        overflow: hidden;
        transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
    }
    .auth-input-group:focus-within {
        background-color: #ffffff;
        border-color: #1E3A8A;
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
    }
    .auth-input-group.is-invalid {
        border-color: #DC3545;
    }
    .auth-input-group.is-invalid:focus-within {
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15);
    }
    .auth-input-group .input-group-text,
    .auth-input-group .form-control,
    .auth-input-group .btn {
        background-color: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        margin-left: 0 !important;
        position: static;
    }
    .auth-input-group .input-group-text {
        flex: 0 0 auto;
        padding: .65rem .5rem .65rem .9rem;
        color: #64748B;
    }
    .auth-input-group .form-control {
        flex: 1 1 auto;
        min-width: 0;
        padding: .65rem .75rem .65rem .35rem;
    }
    .auth-input-group .form-control:first-child {
        padding-left: .9rem;
    }
    .auth-input-group .btn {
        flex: 0 0 auto;
        padding: .65rem .8rem;
        color: #64748B;
    }
    .auth-input-group .btn:hover { color: #0F2B70; }
    .auth-input-group .form-control:-webkit-autofill {
        -webkit-box-shadow: 0 0 0 1000px #F8FAFC inset;
        transition: background-color 5000s ease-in-out 0s;
    }

    .btn-auth-primary { background-color: #0F2B70; border-color: #0F2B70; border-radius: .75rem; padding: .7rem 1rem; letter-spacing: .04em; }
    .btn-auth-primary:hover { background-color: #1E3A8A; border-color: #1E3A8A; }
</style>
@endpush

@section('content')
<div class="container auth-wrapper">
    <div class="card border-0 auth-card">
        <div class="card-body p-4 p-sm-5">
            {{-- Brand Pill --}}
            <div class="d-flex justify-content-center mb-4">
                <div class="auth-brand-pill d-inline-flex align-items-center gap-2">
                    <img src="{{ asset('images/otofix-logo.png') }}" alt="Logo OtoFix" class="auth-brand-logo">
                    <span class="fs-5 fw-bold" style="color:#0F2B70;">OtoFix</span>
                </div>
            </div>

            {{-- Tab Switcher --}}
            <div class="auth-tabs d-flex gap-1 mb-4">
                <a href="{{ route('login') }}" class="auth-tab">
                    <i class="bi bi-lock me-1"></i>Masuk (Login)
                </a>
                <a href="{{ route('register') }}" class="auth-tab active">
                    <i class="bi bi-person-plus me-1"></i>Daftar Akun
                </a>
            </div>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <div class="input-group auth-input-group @error('name') is-invalid @enderror">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus maxlength="100"
                               class="form-control"
                               placeholder="cth. Bambang Pamungkas">
                    </div>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Petugas <span class="text-danger">*</span></label>
                    <div class="input-group auth-input-group @error('email') is-invalid @enderror">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" maxlength="100"
                               class="form-control"
                               placeholder="kasir@otofix.id">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-sm-6">
                        <label for="password" class="form-label small fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                        <div class="input-group auth-input-group @error('password') is-invalid @enderror">
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   class="form-control"
                                   placeholder="Min. 8 karakter">
                            <button type="button" class="btn js-toggle-pw" data-target="password" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="password-confirm" class="form-label small fw-semibold">Konfirmasi Sandi <span class="text-danger">*</span></label>
                        <div class="input-group auth-input-group">
                            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                                   class="form-control"
                                   placeholder="Ulangi sandi">
                            <button type="button" class="btn js-toggle-pw" data-target="password-confirm" aria-label="Tampilkan konfirmasi sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-auth-primary w-100 fw-bold">
                    REGISTER <i class="bi bi-arrow-right ms-1"></i>
                </button>
                
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-toggle-pw').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        const show  = input.type === 'password';
        input.type  = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
});
</script>
@endpush