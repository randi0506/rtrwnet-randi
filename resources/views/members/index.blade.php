@extends('layouts.app')
@section('title', 'Daftar Member')

@section('content')
<div class="container-fluid px-4">
    
    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h3 class="fw-bold"><i class="fas fa-users me-2"></i>Member Hotspot</h3>
            <p class="text-muted">Kelola pelanggan bulanan / rumahan.</p>
        </div>
        <a href="{{ route('members.create') }}" class="btn btn-primary fw-bold">
            <i class="fas fa-plus-circle me-1"></i> Tambah Member
        </a>
    </div>

    {{-- ALERT --}}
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
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Paket Langganan</th>
                            <th>Login Mikrotik</th>
                            <th>Status</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            
                            {{-- KOLOM PELANGGAN --}}
                            <td>
                                <div class="fw-bold text-dark">{{ $member->name }}</div>
                                <div class="small text-muted"><i class="fab fa-whatsapp me-1"></i> {{ $member->phone ?? '-' }}</div>
                            </td>

                            {{-- KOLOM PAKET --}}
                            <td>
                                <span class="badge bg-info text-dark">{{ $member->profile->name ?? 'Deleted Profile' }}</span>
                                <div class="small text-muted mt-1">
                                    Rp {{ number_format($member->profile->price ?? 0, 0, ',', '.') }}
                                </div>
                            </td>

                            {{-- KOLOM USERNAME --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-2 text-primary fw-bold font-monospace">{{ $member->username }}</div>
                                    <button class="btn btn-link btn-sm p-0 text-muted" onclick="navigator.clipboard.writeText('{{ $member->password }}'); alert('Password disalin!');" title="Salin Password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                </div>
                            </td>

                            {{-- KOLOM STATUS (AKTIF / ISOLIR) --}}
                            <td>
                                @if($member->status == 'active')
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i> Aktif</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-ban me-1"></i> Terisolir</span>
                                @endif
                            </td>

                            {{-- KOLOM EXPIRED --}}
                            <td>
                                {{ $member->expired_at ? \Carbon\Carbon::parse($member->expired_at)->format('d M Y') : '-' }}
                                @if($member->status == 'active' && \Carbon\Carbon::parse($member->expired_at)->isPast())
                                    <br><span class="text-danger small fw-bold">Telat Bayar!</span>
                                @endif
                            </td>

                            {{-- KOLOM AKSI --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    {{-- TOMBOL TOGGLE (ENABLE / DISABLE) --}}
                                    <form action="{{ route('members.toggle', $member->id) }}" method="POST">
                                        @csrf
                                        @if($member->status == 'active')
                                            {{-- Tombol Matikan --}}
                                            <button type="submit" class="btn btn-outline-warning btn-sm" title="Matikan Internet (Isolir)" onclick="return confirm('Yakin ingin mematikan internet member ini?');">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        @else
                                            {{-- Tombol Hidupkan --}}
                                            <button type="submit" class="btn btn-success btn-sm" title="Hidupkan Kembali" onclick="return confirm('Aktifkan kembali internet member ini?');">
                                                <i class="fas fa-bolt"></i>
                                            </button>
                                        @endif
                                    </form>

                                    {{-- TOMBOL DELETE --}}
                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Hapus permanen {{ $member->name }} dari Database & Mikrotik?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Permanen">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-user-slash fa-3x mb-3 opacity-25"></i><br>
                                Belum ada member terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection