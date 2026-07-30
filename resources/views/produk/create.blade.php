@extends('layouts.app')

@section('content')
<style>
    :root {
        --blue-main: #1e40af;
        --blue-dark: #1e3a8a;
        --blue-light: #dbeafe;
        --bg-slate: #f8fafc;
    }

    body {
        background-color: var(--bg-slate) !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .banner-blue-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1e40af 100%) !important;
        color: #ffffff !important;
        border-radius: 16px;
        padding: 1.8rem 2rem;
        box-shadow: 0 10px 25px -5px rgba(30, 64, 175, 0.25);
    }

    .custom-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .form-label-custom {
        font-weight: 600;
        color: #334155;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .form-control-custom, 
    .form-select-custom {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 0.65rem 1rem;
        font-size: 0.95rem;
        background-color: #ffffff;
        transition: all 0.2s ease;
    }

    .form-control-custom:focus, 
    .form-select-custom:focus {
        border-color: var(--blue-main) !important;
        box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.15) !important;
        outline: none;
    }

    .btn-submit-blue {
        background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
        border: none !important;
        color: #ffffff !important;
        padding: 0.65rem 1.6rem;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.25);
        transition: all 0.2s ease;
    }

    .btn-submit-blue:hover {
        background: linear-gradient(135deg, #0f172a, #1e3a8a) !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(30, 64, 175, 0.35);
        color: #ffffff !important;
    }

    .btn-cancel-custom {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 0.65rem 1.6rem;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-cancel-custom:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }

    .input-group-text-custom {
        background-color: #f8fafc;
        border: 1px solid #cbd5e1;
        border-right: none;
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
        color: #64748b;
    }

    .has-prefix .form-control-custom {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
</style>

<div class="container-fluid px-4 py-4">
    {{-- BANNER HEADER --}}
    <div class="banner-blue-gradient mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-box-seam"></i> Tambah Produk Baru
            </h3>
            <p class="mb-0 text-white-50 fs-6">Lengkapi formulir di bawah ini untuk menambahkan barang baru ke katalog.</p>
        </div>
        <div>
            <a href="{{ route('produk.index') }}" class="btn btn-cancel-custom">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    {{-- FORM CONTAINER --}}
    <div class="custom-card p-4">
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                {{-- FOTO PRODUK (DISINILAH TAMPILAN FOTO DIATUR) --}}
                <div class="col-12">
                    <label for="foto" class="form-label-custom">Foto Produk</label>
                    <div class="input-group has-prefix">
                        <span class="input-group-text input-group-text-custom">
                            <i class="bi bi-image"></i>
                        </span>
                        <input type="file" 
                               name="foto" 
                               id="foto" 
                               class="form-control form-control-custom @error('foto') is-invalid @enderror" 
                               accept="image/*">
                    </div>
                    <small class="text-muted mt-1 d-block">Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB)</small>
                    @error('foto')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- NAMA PRODUK --}}
                <div class="col-md-6">
                    <label for="nama" class="form-label-custom">
                        Nama Produk <span class="text-danger">*</span>
                    </label>
                    <div class="input-group has-prefix">
                        <span class="input-group-text input-group-text-custom">
                            <i class="bi bi-box"></i>
                        </span>
                        <input type="text" 
                               name="nama" 
                               id="nama" 
                               class="form-control form-control-custom @error('nama') is-invalid @enderror" 
                               placeholder="Contoh: Kopi Susu Gula Aren" 
                               value="{{ old('nama') }}" 
                               required>
                    </div>
                    @error('nama')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- JENIS PRODUK --}}
                <div class="col-md-6">
                    <label for="jenis_produk" class="form-label-custom">
                        Jenis Produk <span class="text-danger">*</span>
                    </label>
                    <select name="jenis_produk" 
                            id="jenis_produk" 
                            class="form-select form-select-custom @error('jenis_produk') is-invalid @enderror" 
                            required>
                        <option value="" disabled selected>-- Pilih Jenis Produk --</option>
                        <option value="Makanan" {{ old('jenis_produk') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="Minuman" {{ old('jenis_produk') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="Snack" {{ old('jenis_produk') == 'Snack' ? 'selected' : '' }}>Snack</option>
                        <option value="Lainnya" {{ old('jenis_produk') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('jenis_produk')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- HARGA BELI --}}
                <div class="col-md-6">
                    <label for="harga_beli" class="form-label-custom">
                        Harga Beli (Modal) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group has-prefix">
                        <span class="input-group-text input-group-text-custom">Rp</span>
                        <input type="number" 
                               name="harga_beli" 
                               id="harga_beli" 
                               class="form-control form-control-custom @error('harga_beli') is-invalid @enderror" 
                               placeholder="0" 
                               value="{{ old('harga_beli') }}" 
                               required>
                    </div>
                    @error('harga_beli')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- HARGA JUAL --}}
                <div class="col-md-6">
                    <label for="harga_jual" class="form-label-custom">
                        Harga Jual <span class="text-danger">*</span>
                    </label>
                    <div class="input-group has-prefix">
                        <span class="input-group-text input-group-text-custom">Rp</span>
                        <input type="number" 
                               name="harga_jual" 
                               id="harga_jual" 
                               class="form-control form-control-custom @error('harga_jual') is-invalid @enderror" 
                               placeholder="0" 
                               value="{{ old('harga_jual') }}" 
                               required>
                    </div>
                    @error('harga_jual')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- STOK AWAL --}}
                <div class="col-md-6">
                    <label for="stok" class="form-label-custom">
                        Stok Awal / Gudang <span class="text-danger">*</span>
                    </label>
                    <div class="input-group has-prefix">
                        <span class="input-group-text input-group-text-custom">
                            <i class="bi bi-layers"></i>
                        </span>
                        <input type="number" 
                               name="stok" 
                               id="stok" 
                               class="form-control form-control-custom @error('stok') is-invalid @enderror" 
                               placeholder="0" 
                               value="{{ old('stok', 0) }}" 
                               required>
                    </div>
                    @error('stok')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- SATUAN --}}
                <div class="col-md-6">
                    <label for="satuan" class="form-label-custom">
                        Satuan <span class="text-danger">*</span>
                    </label>
                    <select name="satuan" 
                            id="satuan" 
                            class="form-select form-select-custom @error('satuan') is-invalid @enderror" 
                            required>
                        <option value="" disabled selected>-- Pilih Satuan --</option>
                        <option value="Pcs" {{ old('satuan') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="Porsi" {{ old('satuan') == 'Porsi' ? 'selected' : '' }}>Porsi</option>
                        <option value="Botol" {{ old('satuan') == 'Botol' ? 'selected' : '' }}>Botol</option>
                        <option value="Cup" {{ old('satuan') == 'Cup' ? 'selected' : '' }}>Cup</option>
                        <option value="Box" {{ old('satuan') == 'Box' ? 'selected' : '' }}>Box</option>
                    </select>
                    @error('satuan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div class="col-12">
                    <label for="deskripsi" class="form-label-custom">Deskripsi</label>
                    <textarea name="deskripsi" 
                              id="deskripsi" 
                              rows="3" 
                              class="form-control form-control-custom" 
                              placeholder="Tambahkan catatan atau deskripsi produk di sini...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <hr class="my-4" style="border-color: #e2e8f0;">

            {{-- TOMBOL AKSI --}}
            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-submit-blue d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Simpan Produk</span>
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-cancel-custom">
                    <i class="bi bi-arrow-left me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection