@extends('layouts.app')
@section('title', 'Tambah Paket Baru')

@section('content')
    <div class="container px-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold"><i class="fas fa-plus-circle me-2"></i>Buat Paket Baru</h4>
            <a href="{{ route('profiles.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('profiles.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Paket (Mikrotik Profile)</label>
                            <input type="text" name="name" class="form-control" required
                                placeholder="Contoh: 1JAM-2K">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga Jual (Rp)</label>
                            <input type="number" name="price" class="form-control" required placeholder="2000">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Speed (Rate Limit)</label>
                            <input type="text" name="rate_limit" class="form-control" placeholder="1M/1M">
                            <div class="form-text small">Contoh: 1M/1M, 512k/2M</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Shared Users</label>
                            <input type="number" name="shared_users" class="form-control" value="1" required>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Tambahkan di create.blade.php --}}

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Expired Mode</label>
                                <select name="expired_mode" class="form-select" required>
                                    <option value="remove">Remove (Hapus User & Jadwal)</option>
                                    <option value="notice">Notice (Nonaktifkan User)</option>
                                    <option value="none">None (Tidak ada aksi)</option>
                                </select>
                                <div class="form-text small">Apa yang terjadi saat masa aktif habis.</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Address Pool (IP Pool)</label>
                                <select name="address_pool" class="form-select">
                                    <option value="none">None (Tanpa Pool Khusus)</option>
                                    @if (isset($pools) && is_array($pools))
                                        @foreach ($pools as $pool)
                                            <option value="{{ $pool['name'] }}">{{ $pool['name'] }} ({{ $pool['ranges'] }})
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="form-text small">Pilih Pool IP dari Mikrotik (Opsional).</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Validity (Masa Aktif)</label>
                            <input type="text" name="validity" class="form-control" placeholder="1d">
                            <div class="form-text small">Contoh: 1d (1 Hari), 30d (1 Bulan)</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Limit Uptime (Jatah Waktu)</label>
                            <input type="text" name="limit_uptime" class="form-control" placeholder="3h">
                            <div class="form-text small">Contoh: 3h (3 Jam). Kosongkan jika unlimited.</div>
                        </div>
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary fw-bold">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
