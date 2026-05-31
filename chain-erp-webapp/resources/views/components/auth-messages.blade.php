{{-- resources/views/components/auth-messages.blade.php --}}

{{-- Menampilkan Error Validasi (Email/Password salah, dsb) --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-start mb-3"
        role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3 mt-1"></i>
        <div>
            <h6 class="fw-bold mb-1">Terjadi Kesalahan!</h6>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Menampilkan Pesan Session Error (Akun Non-Aktif/Banned) --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-3"
        role="alert">
        <i class="bi bi-shield-lock-fill fs-4 me-3"></i>
        <div>
            <strong>{{ session('error') }}</strong>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Menampilkan Pesan Sukses (Setelah Logout/Ganti Password) --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-3"
        role="alert">
        <i class="bi bi-check-circle-fill fs-4 me-3"></i>
        <div>
            <strong>{{ session('success') }}</strong>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
