@extends('layouts.app')
@section('title', 'Edit Paket Hotspot')

@section('content')
<div class="container px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold"><i class="fas fa-edit me-2"></i>Edit Paket</h4>
        <a href="{{ route('profiles.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            
            <form action="{{ route('profiles.update', $profile->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- WAJIB: Method PUT untuk Edit --}}

                <div class="row">
                    {{-- KOLOM KIRI: SETTING MIKROTIK --}}
                    <div class="col-md-6 border-end">
                        <h6 class="text-primary fw-bold mb-3">Konfigurasi Mikrotik</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Profile (Di Mikrotik)</label>
                            <input type="text" name="name" class="form-control" value="{{ $profile->name }}" required>
                            <div class="form-text text-danger">Hati-hati mengubah nama, pastikan tidak bentrok.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rate Limit (Speed)</label>
                                <input type="text" name="rate_limit" class="form-control" value="{{ $profile->rate_limit }}" placeholder="1M/1M">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shared Users</label>
                                <input type="number" name="shared_users" class="form-control" value="{{ $profile->shared_users }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: SETTING APLIKASI --}}
                    <div class="col-md-6 ps-md-4">
                        <h6 class="text-success fw-bold mb-3">Konfigurasi Penjualan</h6>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Jual (Rp)</label>
                            <input type="number" name="price" class="form-control form-control-lg" value="{{ $profile->price }}" required>
                            <div class="form-text">Harga baru hanya berlaku untuk voucher yang dicetak selanjutnya.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Masa Aktif (Validity)</label>
                            <input type="text" name="validity" class="form-control" value="{{ $profile->validity }}" placeholder="Contoh: 1d">
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-bold">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection