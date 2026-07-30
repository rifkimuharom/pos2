@extends('layouts.app')

@section('title', 'Tambah User - Kodenie')

@section('content')

<style>
    .banner-blue-gradient {
        background: linear-gradient(135deg, #020617 0%, #1e3a8a 55%, #3b82f6 100%) !important;
        color: white !important;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(37, 99, 235, 0.25);
        position: relative;
        overflow: hidden;
    }

    .form-card {
        border: 1px solid #e2e8f0;
        border-radius: 20px;
    }

    .avatar-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1d4ed8;
        font-weight: 700;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 3px solid #fff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    }

    .avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border-color: #e2e8f0;
        padding: 0.7rem 1rem;
        transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .input-icon {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #64748b;
        border-radius: 12px 0 0 12px;
    }

    .btn-save {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        border: none;
        color: white;
        border-radius: 50px;
        padding: 0.7rem 1.75rem;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-save:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .btn-back {
        background: #f1f5f9;
        border: none;
        color: #64748b;
        border-radius: 50px;
        padding: 0.7rem 1.5rem;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.4rem;
        font-size: 0.9rem;
    }

    .form-text {
        font-size: 0.8rem;
        color: #94a3b8;
    }
</style>

{{-- HEADER BANNER BIRU --}}
<div class="banner-blue-gradient p-4 p-md-5 rounded-4 mb-4">
    <h2 class="fw-bold mb-1 text-white d-flex align-items-center gap-2">
        <i class="bi bi-person-plus-fill fs-2"></i> Tambah User Baru
    </h2>
    <p class="text-white opacity-75 small mb-0">
        Tambahkan pengguna baru, atur email, password, dan hak akses role.
    </p>
</div>

{{-- FORM CARD --}}
<div class="card border-0 shadow-sm form-card mb-4">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Foto Profil --}}
            <div class="mb-4">
                <label class="form-label">Foto Profil</label>
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    <div class="avatar-preview" id="avatarPreview">
                        <i class="bi bi-person" style="font-size: 2rem;"></i>
                    </div>
                    <div>
                        <input type="file" 
                               name="photo" 
                               id="photoInput"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp"
                               style="max-width: 280px;">
                        <div class="form-text mt-1">
                            Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB)
                        </div>
                    </div>
                </div>
                @error('photo')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nama Lengkap --}}
            <div class="mb-4">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text input-icon">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" 
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>
                @error('name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email & Password --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text input-icon">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" 
                               placeholder="email@contoh.com"
                               required>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text input-icon">
                            <i class="bi bi-key"></i>
                        </span>
                        <input type="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Minimal 8 karakter"
                               required>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text input-icon">
                        <i class="bi bi-key-fill"></i>
                    </span>
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control" 
                           placeholder="Ulangi password"
                           required>
                </div>
            </div>

            {{-- Role Access --}}
            <div class="mb-4">
                <label class="form-label">Role Access</label>
                <div class="input-group">
                    <span class="input-group-text input-icon">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                    <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                        <option value="">Pilih Role</option>
                        @foreach($roles ?? [] as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('role_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">

            {{-- Buttons --}}
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-save d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i>
                    Simpan User
                </button>
                <a href="{{ route('admin.users') }}" class="btn btn-back d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Preview foto saat dipilih
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('avatarPreview');
                preview.innerHTML = `<img src="${event.target.result}" alt="Preview">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection