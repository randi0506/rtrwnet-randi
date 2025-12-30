@extends('layouts.app')
@section('title', 'Tambah Member Baru')

@section('content')
<div class="container-fluid px-4">
    <div class="mt-4 mb-3">
        <h3 class="fw-bold">Tambah Member Baru</h3>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-user-plus me-2"></i>Formulir Pendaftaran</h6>
                </div>
                <div class="card-body p-4">
                    
                    {{-- Tampilkan Error Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('members.store') }}" method="POST">
                        @csrf

                        {{-- BAGIAN 1: BIODATA PELANGGAN --}}
                        <h6 class="text-muted border-bottom pb-2 mb-3">A. Data Pribadi</h6>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. WhatsApp (HP)</label>
                                <input type="text" name="phone" class="form-control" placeholder="08xxxx" value="{{ old('phone') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Pemasangan</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap rumah...">{{ old('address') }}</textarea>
                        </div>

                        {{-- BAGIAN 2: AKUN INTERNET --}}
                        <h6 class="text-muted border-bottom pb-2 mb-3">B. Akun Hotspot Mikrotik</h6>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Username Login <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="budi123" value="{{ old('username') }}" required>
                                </div>
                                <div class="form-text small">Tanpa spasi. Ini dipakai login di HP.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-key"></i></span>
                                    <input type="text" name="password" class="form-control" placeholder="12345" value="{{ old('password') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Paket Langganan <span class="text-danger">*</span></label>
                            <select name="hotspot_profile_id" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Paket Bulanan --</option>
                                @foreach($profiles as $profile)
                                    <option value="{{ $profile->id }}" {{ old('hotspot_profile_id') == $profile->id ? 'selected' : '' }}>
                                        {{ $profile->name }} - Rp {{ number_format($profile->price,0,',','.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('members.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4">
                                <i class="fas fa-save me-2"></i> Simpan Member
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- INFO PANEL --}}
        <div class="col-md-4">
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="fas fa-info-circle me-1"></i> Catatan Penting</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Data ini akan <strong>disinkronkan langsung</strong> ke Router Mikrotik.</li>
                        <li>Pastikan Username <strong>unik</strong> (belum pernah dipakai member lain).</li>
                        <li>Secara default, status member akan langsung <strong>AKTIF</strong> setelah disimpan.</li>
                        <li>Masa aktif default di aplikasi diset <strong>1 Bulan</strong> dari hari ini.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection