{{-- resources/views/components/auth-messages.blade.php --}}

{{-- Menampilkan Error Validasi (Email/Password salah) --}}
@if ($errors->any())
    <div class="alert alert-danger py-2 border-0 shadow-sm mb-3">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <small class="fw-bold">{{ $errors->first() }}</small>
        </div>
    </div>
@endif

{{-- Menampilkan Pesan Session Error (Akun Non-Aktif/Banned) --}}
@if (session('error'))
    <div class="alert alert-warning py-2 border-0 shadow-sm mb-3">
        <div class="d-flex align-items-center">
            <i class="bi bi-shield-lock-fill me-2"></i>
            <small class="fw-bold">{{ session('error') }}</small>
        </div>
    </div>
@endif

{{-- Menampilkan Pesan Sukses (Setelah Logout/Ganti Password) --}}
@if (session('success'))
    <div class="alert alert-success py-2 border-0 shadow-sm mb-3">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2"></i>
            <small class="fw-bold">{{ session('success') }}</small>
        </div>
    </div>
@endif
