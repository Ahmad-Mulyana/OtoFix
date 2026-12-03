@extends('layouts.app')

@section('title', 'Masuk - OtoFix')

@push('styles')
<style>
    .auth-wrapper { min-height: calc(100vh - 3rem); display: flex; align-items: center; justify-content: center; }
    .auth-card {
        width: 100%; max-width: 460px; border-radius: 1.25rem;
        background: radial-gradient(circle at 100% 0%, rgba(249, 115, 22, 0.09) 0%, #ffffff 42%);
        box-shadow: 0 20px 50px rgba(30, 58, 138, 0.08);
    }
    .auth-brand-pill { background-color: #F1F5FF; border-radius: 999px; padding: .45rem 1.1rem; }
    .auth-tabs { background-color: #EBF1FF; border-radius: .75rem; padding: .28rem; }
    .auth-tab {
        flex: 1; text-align: center; padding: .55rem .75rem; border-radius: .6rem;
        font-size: .85rem; font-weight: 600; text-decoration: none; transition: all .15s ease;
    }
    .auth-tab.active { background-color: #0F2B70; color: #fff; box-shadow: 0 4px 12px rgba(15, 43, 112, 0.2); }
    .auth-tab:not(.active) { color: #475569; }
    .auth-tab:not(.active):hover { color: #0F2B70; }
    .auth-input-group .input-group-text,
    .auth-input-group .form-control,
    .auth-input-group .btn { background-color: #F8FAFC; border-color: #E2E8F0; }
    .auth-input-group .form-control:focus { background-color: #fff; box-shadow: none; border-color: #1E3A8A; }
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
                    <span class="otofix-logo d-flex align-items-center justify-content-center text-white" style="width:32px;height:32px;border-radius:8px;">
                        <i class="bi bi-wrench-adjustable-circle-fill"></i>
                    </span>
                    <span class="fs-5 fw-bold" style="color:#0F2B70;">OtoFix<span style="color:#C2410C;font-weight:600;"> PRO</span></span>
                </div>
            </div>

            {{-- Tab Switcher --}}
            <div class="auth-tabs d-flex gap-1 mb-4">
                <a href="{{ route('login') }}" class="auth-tab active">
                    <i class="bi bi-lock me-1"></i>Masuk (Login)
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="auth-tab">
                        <i class="bi bi-person-plus me-1"></i>Daftar Akun
                    </a>
                @endif
            </div>

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Petugas <span class="text-danger">*</span></label>
                    <div class="input-group auth-input-group">
                        <span class="input-group-text border-end-0 text-muted"><i class="bi bi-person-vcard"></i></span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                               class="form-control border-start-0 @error('email') is-invalid @enderror"
                               placeholder="admin@otofix.id">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi (Password) <span class="text-danger">*</span></label>
                    <div class="input-group auth-input-group">
                        <span class="input-group-text border-end-0 text-muted"><i class="bi bi-key"></i></span>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi">
                        <button type="button" class="btn border-start-0 text-muted js-toggle-pw" data-target="password" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="small text-decoration-none fw-medium" style="color:#1E3A8A;" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-auth-primary w-100 fw-bold">
                    LOGIN <i class="bi bi-arrow-right ms-1"></i>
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
