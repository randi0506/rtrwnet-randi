@extends('layouts.app')
@section('title', 'Generate Voucher')

@section('content')
    <div class="container-fluid px-4">

        {{-- HEADER HALAMAN --}}
        <div class="mt-4 mb-3">
            <h3 class="fw-bold"><i class="fas fa-magic me-2"></i>Generate Voucher</h3>
            <p class="text-muted">Buat kode voucher hotspot secara massal.</p>
        </div>

        <div class="row justify-content-center">

            {{-- KOLOM KIRI: FORM GENERATOR --}}
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0 fw-bold">Form Generator</h5>
                    </div>
                    <div class="card-body p-4">

                        {{-- ALERT ERROR / SUCCESS --}}
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('vouchers.store') }}" method="POST">
                            @csrf

                            {{-- 1. PENGATURAN DASAR --}}
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-sliders-h me-1"></i> Pengaturan Dasar
                            </h6>

                            <div class="row mb-3">
                                {{-- Input Jumlah --}}
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Jumlah (Qty)</label>
                                    <input type="number" name="qty" class="form-control" placeholder="1 - 500"
                                        min="1" max="500" value="10" required>
                                    <div class="form-text">Maksimal 500 voucher sekali proses.</div>
                                </div>

                                {{-- Input Paket (Profile) --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pilih Paket (Profile)</label>
                                    <select class="form-select" name="profile_id" id="profileSelect" required>

                                        {{-- OPSI 1: PLACEHOLDER --}}
                                        {{-- Logika: Jika tidak ada data lama (old), maka ini yang selected --}}
                                        <option value="" disabled {{ old('hotspot_profile_id') ? '' : 'selected' }}>
                                            -- Pilih Paket --
                                        </option>

                                        {{-- OPSI 2: LOOPING PAKET --}}
                                        @foreach ($profiles as $profile)
                                            <option value="{{ $profile->id }}" {{-- FITUR MEMORY: Jika ID ini sama dengan yang dipilih sebelumnya, tambahkan 'selected' --}}
                                                {{ old('hotspot_profile_id') == $profile->id ? 'selected' : '' }}
                                                {{-- DATA ATTRIBUTES (JANGAN DIHAPUS) --}} data-price="{{ $profile->price }}"
                                                data-validity="{{ $profile->validity }}"
                                                data-uptime="{{ $profile->limit_uptime }}"
                                                data-limit="{{ $profile->rate_limit }}">

                                                {{ $profile->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                    <div class="form-text">Harga & Limit mengikuti profil ini.</div>
                                </div>
                            </div>

                            {{-- AREA DETAIL PAKET (Read Only - Muncul Otomatis) --}}
                            <div class="card bg-light border-0 mb-4 d-none" id="detailCard">
                                <div class="card-body py-2">
                                    <h6 class="fw-bold text-primary mb-2">
                                        <i class="fas fa-info-circle me-1"></i> Detail Paket
                                    </h6>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label class="small text-muted">Harga</label>
                                            <input type="text" class="form-control form-control-sm fw-bold"
                                                id="detailPrice" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">Masa Aktif</label>
                                            <input type="text" class="form-control form-control-sm" id="detailValidity"
                                                readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">Jatah Waktu</label>
                                            <input type="text" class="form-control form-control-sm" id="detailUptime"
                                                readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">Kecepatan</label>
                                            <input type="text" class="form-control form-control-sm" id="detailLimit"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Input Mode User --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Mode User</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user-lock"></i></span>
                                    <input type="text" class="form-control bg-light" value="Username = Password"
                                        readonly>
                                </div>
                                <div class="form-text small">Saat ini sistem menggunakan mode kode voucher (User & Pass
                                    sama).</div>
                            </div>

                            <hr>

                            {{-- 2. FORMAT KODE --}}
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-font me-1"></i> Format Kode
                            </h6>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Panjang Kode</label>
                                    <select name="length" class="form-select">
                                        <option value="4">4 Karakter (Contoh: A7B2)</option>
                                        <option value="5">5 Karakter</option>
                                        <option value="6" selected>6 Karakter (Standar)</option>
                                        <option value="8">8 Karakter</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prefix (Awalan)</label>
                                    <input type="text" name="prefix" class="form-control" placeholder="Contoh: VC"
                                        maxlength="5">
                                    <div class="form-text">Opsional. Contoh hasil: <b>VC-X7Y2</b></div>
                                </div>
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                    <i class="fas fa-print me-2"></i> Generate Voucher
                                </button>
                                <a href="{{ route('vouchers.index') }}" class="btn btn-outline-secondary">
                                    Batal / Kembali
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: PANEL INFORMASI --}}
            <div class="col-md-4 mt-4 mt-md-0">
                <div class="card bg-light border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold"><i class="fas fa-info-circle me-1"></i> Informasi</h6>
                        <p class="small text-muted mb-0">
                            Proses generate akan melakukan dua hal sekaligus:
                        </p>
                        <ol class="small text-muted ps-3 mt-2">
                            <li>Membuat User Hotspot di Router Mikrotik Anda.</li>
                            <li>Menyimpan data voucher ke Database Aplikasi untuk laporan keuangan.</li>
                        </ol>
                        <div class="alert alert-warning small mb-0">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Pastikan Router terkoneksi (Online) sebelum melakukan generate.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPT: LOGIKA DETAIL PAKET --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Definisi Elemen DOM
            const profileSelect = document.getElementById('profileSelect');
            const detailCard = document.getElementById('detailCard');
            const detailPrice = document.getElementById('detailPrice');
            const detailValidity = document.getElementById('detailValidity');
            const detailUptime = document.getElementById('detailUptime');
            const detailLimit = document.getElementById('detailLimit');

            // Helper: Format Rupiah
            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(number);
            };

            // 2. Event Listener Change Dropdown
            profileSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (selectedOption.value) {
                    // Ambil Data Attributes
                    const price = selectedOption.getAttribute('data-price');
                    const validity = selectedOption.getAttribute('data-validity');
                    const uptime = selectedOption.getAttribute('data-uptime');
                    const limit = selectedOption.getAttribute('data-limit');

                    // Isi Kolom ReadOnly
                    detailPrice.value = formatRupiah(price);
                    detailValidity.value = validity ? validity : '-';
                    detailUptime.value = uptime ? uptime : 'Unlimited';
                    detailLimit.value = limit ? limit : 'Unlimited';

                    // Tampilkan Card
                    detailCard.classList.remove('d-none');
                    detailCard.classList.add('animate__animated',
                    'animate__fadeIn'); // Opsional jika pakai Animate.css
                } else {
                    detailCard.classList.add('d-none');
                }
            });
        });
    </script>
@endsection
