@extends('layouts.app')
@section('title', 'Paket Hotspot')

@section('content')
    <div class="container-fluid px-4">

        {{-- HEADER HALAMAN --}}
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <div>
                <h3 class="fw-bold"><i class="fas fa-tags me-2"></i>Paket Hotspot</h3>
                <p class="text-muted mb-0">Kelola profil paket internet, harga, dan durasi.</p>
            </div>
            <div class="d-flex gap-2">
                {{-- TOMBOL TAMBAH (SEKARANG DIRECT LINK KE HALAMAN CREATE) --}}
                <a href="{{ route('profiles.create') }}" class="btn btn-primary fw-bold shadow-sm">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Paket
                </a>
            </div>

            <form action="{{ route('profiles.sync') }}" method="POST"
                onsubmit="return confirm('Update data profile dari Mikrotik? Harga mungkin perlu dicek ulang manual.');">
                @csrf
                <button type="submit" class="btn btn-warning text-dark">
                    <i class="fas fa-sync-alt"></i> Sync dari Mikrotik
                </button>
            </form>
        </div>

        {{-- ALERT PESAN --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TABEL DATA --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Nama Paket</th>
                                <th>Limit (Up/Down)</th>
                                <th>Masa Aktif</th>
                                <th width="20%">Detail Teknis</th>
                                <th>Harga Jual</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($profiles as $p)
                                <tr>
                                    {{-- 1. NAMA PAKET --}}
                                    <td class="ps-4 fw-bold text-primary">
                                        {{ $p->name }}
                                    </td>

                                    {{-- 2. LIMIT SPEED --}}
                                    <td>
                                        @if ($p->rate_limit)
                                            <span class="badge bg-info text-dark">{{ $p->rate_limit }}</span>
                                        @else
                                            <span class="text-muted small">Unlimited</span>
                                        @endif
                                    </td>

                                    {{-- 3. MASA AKTIF --}}
                                    <td>
                                        <div class="d-flex flex-column small">
                                            {{-- Validity --}}
                                            @if ($p->validity)
                                                <div class="mb-1">
                                                    <i class="fas fa-calendar-alt text-muted me-1" style="width:15px"></i>
                                                    <strong>Valid:</strong> {{ $p->validity }}
                                                </div>
                                            @endif

                                            {{-- Uptime --}}
                                            @if ($p->limit_uptime)
                                                <div>
                                                    <i class="fas fa-clock text-muted me-1" style="width:15px"></i>
                                                    <strong>Limit:</strong> {{ $p->limit_uptime }}
                                                </div>
                                            @endif

                                            @if (!$p->validity && !$p->limit_uptime)
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- 4. DETAIL TEKNIS --}}
                                    <td>
                                        <div class="small text-secondary" style="font-size: 0.85rem; line-height: 1.6;">
                                            <div><span class="text-muted">Pool:</span> {{ $p->pool_name ?? 'dhcp_pool1' }}
                                            </div>
                                            <div><span class="text-muted">Shared:</span> {{ $p->shared_users }} Device</div>
                                            <div>
                                                <span class="text-muted">Exp Mode:</span>
                                                @php
                                                    $mode = $p->type == 'member' ? 'disable' : 'remove';
                                                    $bg = $mode == 'remove' ? 'bg-dark' : 'bg-warning text-dark';
                                                @endphp
                                                <span class="badge {{ $bg }}"
                                                    style="font-size: 0.65rem; padding: 2px 6px;">{{ $mode }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- 5. HARGA JUAL --}}
                                    <td>
                                        <span class="fw-bold text-success">
                                            Rp {{ number_format($p->price, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    {{-- 6. AKSI --}}
                                    <td class="text-center">
                                        {{-- Tombol Edit (Trigger Modal Edit) --}}
                                        <button type="button" class="btn btn-warning btn-sm text-white btn-edit"
                                            data-bs-toggle="modal" data-bs-target="#editProfileModal"
                                            data-id="{{ $p->id }}" data-name="{{ $p->name }}"
                                            data-price="{{ $p->price }}" data-rate="{{ $p->rate_limit }}"
                                            data-validity="{{ $p->validity }}" data-uptime="{{ $p->limit_uptime }}"
                                            data-shared="{{ $p->shared_users }}"
                                            data-url="{{ route('profiles.update', $p->id) }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('profiles.destroy', $p->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin hapus paket {{ $p->name }}? Data di Mikrotik juga akan dihapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i><br>
                                        Belum ada paket hotspot.<br>
                                        Silakan klik tombol <strong>Tambah Paket</strong> di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================================= --}}
    {{-- MODAL 2: EDIT PROFILE (MASIH MENGGUNAKAN MODAL) --}}
    {{-- ================================================================================= --}}
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Paket Hotspot</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body">
                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Paket (Profile)</label>
                            <input type="text" name="name" id="editName" class="form-control" required>
                            <div class="form-text text-danger small">Perhatian: Nama profile di Mikrotik akan ikut berubah.
                            </div>
                        </div>

                        {{-- Harga --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Jual (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="price" id="editPrice" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Speed --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Speed (Rate Limit)</label>
                                <input type="text" name="rate_limit" id="editRate" class="form-control"
                                    placeholder="1M/1M">
                            </div>
                            {{-- Shared Users --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Shared Users</label>
                                <input type="number" name="shared_users" id="editShared" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Validity --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Validity (Masa Aktif)</label>
                                <input type="text" name="validity" id="editValidity" class="form-control"
                                    placeholder="1d">
                            </div>
                            {{-- Uptime --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-danger">Limit Uptime</label>
                                <input type="text" name="limit_uptime" id="editUptime" class="form-control"
                                    placeholder="3h">
                            </div>
                        </div>

                        <div class="alert alert-info small py-2 mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Perubahan <strong>Speed & Uptime</strong> hanya berlaku untuk voucher yang <strong>dicetak
                                setelah ini</strong>. Voucher lama aman (tidak berubah).
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning fw-bold text-white shadow-sm">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPT PENGHUBUNG DATA KE MODAL EDIT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil semua tombol edit
            const editButtons = document.querySelectorAll('.btn-edit');
            const editForm = document.getElementById('editForm');

            // Ambil elemen input di modal edit
            const editName = document.getElementById('editName');
            const editPrice = document.getElementById('editPrice');
            const editRate = document.getElementById('editRate');
            const editValidity = document.getElementById('editValidity');
            const editUptime = document.getElementById('editUptime');
            const editShared = document.getElementById('editShared');

            // Loop setiap tombol edit
            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const name = this.getAttribute('data-name');
                    const price = this.getAttribute('data-price');
                    const rate = this.getAttribute('data-rate');
                    const validity = this.getAttribute('data-validity');
                    const uptime = this.getAttribute('data-uptime');
                    const shared = this.getAttribute('data-shared');
                    const url = this.getAttribute('data-url');

                    editName.value = name;
                    editPrice.value = price;
                    editRate.value = rate;
                    editValidity.value = validity;
                    editUptime.value = uptime;
                    editShared.value = shared;

                    editForm.action = url;
                });
            });
        });
    </script>
@endsection
