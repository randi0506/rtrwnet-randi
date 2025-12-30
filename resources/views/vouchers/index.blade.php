@extends('layouts.app')
@section('title', 'Riwayat Voucher')

@section('content')
    <div class="container-fluid px-4">

        {{-- HEADER HALAMAN --}}
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <div>
                <h3 class="fw-bold"><i class="fas fa-ticket-alt me-2"></i>Data Voucher</h3>
                <p class="text-muted mb-0">Riwayat pembuatan dan status penggunaan voucher.</p>
            </div>
            <div>
                {{-- Tombol Cek Income (Sync) --}}
                <form action="{{ route('vouchers.syncActive') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle"></i> Cek Income
                    </button>
                </form>
                <form action="{{ route('vouchers.sync') }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Proses ini akan mengambil semua user dari Mikrotik yang belum ada di database. Lanjutkan?');">
                    @csrf
                    <button type="submit" class="btn btn-info text-white">
                        <i class="fas fa-file-import"></i> Import User dari Mikrotik
                    </button>
                </form>
                {{-- Tombol Generate --}}
                <a href="{{ route('vouchers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i> Generate Baru
                </a>
            </div>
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
                <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- FORM WRAPPER UTAMA (Untuk Mass Delete) --}}
        <form action="{{ route('vouchers.bulk_delete') }}" method="POST" id="bulkDeleteForm">
            @csrf
            @method('DELETE')

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    {{-- TOOLBAR (TOMBOL HAPUS) --}}
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            {{-- Tombol Hapus Selected (Muncul via JS jika ada yg dicentang) --}}
                            <button type="submit" class="btn btn-danger btn-sm d-none" id="btnDeleteSelected"
                                onclick="return confirm('Yakin hapus voucher yang dipilih? User di Mikrotik juga akan dihapus.')">
                                <i class="fas fa-trash me-1"></i> Hapus Terpilih
                            </button>
                        </div>
                        <div>
                            {{-- Tombol Trigger Modal Hapus Sesuai Paket --}}
                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                data-bs-target="#deleteProfileModal">
                                <i class="fas fa-filter me-1"></i> Bersihkan Sesuai Paket
                            </button>
                        </div>
                    </div>

                    {{-- TABEL DATA --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    {{-- CHECKBOX MASTER (SELECT ALL) --}}
                                    <th width="40" class="text-center">
                                        <input type="checkbox" id="checkAll" class="form-check-input">
                                    </th>
                                    <th>Tanggal Buat</th>
                                    <th>Batch ID (Cetak)</th>
                                    <th>Kode Voucher</th>
                                    <th>Paket / Profil</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vouchers as $v)
                                    <tr>
                                        {{-- CHECKBOX ITEM --}}
                                        <td class="text-center">
                                            <input type="checkbox" name="ids[]" value="{{ $v->id }}"
                                                class="form-check-input check-item">
                                        </td>

                                        {{-- Tanggal --}}
                                        <td class="small text-muted">
                                            {{ $v->created_at->format('d M Y H:i') }}
                                        </td>

                                        {{-- Batch ID & Cetak --}}
                                        <td>
                                            @if ($v->realized_at)
                                                <button class="btn btn-secondary btn-sm" disabled title="Sudah terpakai">
                                                    <i class="fas fa-print me-1"></i> {{ $v->comment }}
                                                </button>
                                            @else
                                                <a href="{{ route('vouchers.print', $v->comment) }}" target="_blank"
                                                    class="btn btn-outline-dark btn-sm" title="Cetak Struk Batch Ini">
                                                    <i class="fas fa-print me-1"></i> {{ $v->comment }}
                                                </a>
                                            @endif
                                        </td>

                                        {{-- Kode Voucher (Copyable) --}}
                                        <td>
                                            @if ($v->realized_at)
                                                <button class="btn btn-outline-secondary btn-sm" type="button" disabled>
                                                    <i class="fas fa-copy"></i> {{ $v->username }}
                                                </button>
                                            @else
                                                <div class="input-group input-group-sm" style="width: 160px;">
                                                    <input type="text"
                                                        class="form-control fw-bold text-center font-monospace"
                                                        value="{{ $v->username }}" readonly
                                                        id="code-{{ $v->id }}">
                                                    <button class="btn btn-outline-primary" type="button"
                                                        onclick="copyToClipboard('code-{{ $v->id }}')">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Profile --}}
                                        <td>{{ $v->profile_name }}</td>

                                        {{-- Harga --}}
                                        <td class="fw-bold">Rp {{ number_format($v->price, 0, ',', '.') }}</td>

                                        {{-- Status --}}
                                        <td>
                                            @if ($v->realized_at)
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-check-double me-1"></i> Terpakai
                                                </span>
                                                <div class="small text-muted" style="font-size: 0.7rem;">
                                                    {{ \Carbon\Carbon::parse($v->realized_at)->diffForHumans() }}
                                                </div>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-box me-1"></i> Stok
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi (Hapus Satuan) --}}
                                        <td class="text-center">
                                            {{-- Kita gunakan form terpisah untuk delete satuan agar tidak bentrok dengan form mass delete --}}
                                            {{-- Tapi karena ini di dalam form mass delete, kita tidak bisa nest form --}}
                                            {{-- Solusi: Gunakan button submit dengan formaction (HTML5) atau Javascript --}}
                                            {{-- ATAU paling aman: Link ke route delete khusus (GET) atau Form di luar tabel (pakai modal) --}}
                                            {{-- CARA SIMPLE: Button FormAction --}}
                                            <button type="submit" formaction="{{ route('vouchers.destroy', $v->id) }}"
                                                class="btn btn-danger btn-sm" title="Hapus Satu"
                                                onclick="return confirm('Hapus voucher {{ $v->username }}?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fas fa-ticket-alt fa-3x mb-3 opacity-25"></i><br>
                                            Belum ada voucher dibuat.<br>
                                            Silakan klik tombol <strong>Generate Baru</strong>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $vouchers->links() }}
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- MODAL DELETE BY PROFILE --}}
    <div class="modal fade" id="deleteProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-trash-alt me-2"></i>Hapus Masal per Paket</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('vouchers.profile_delete') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <div class="alert alert-warning small">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Aksi ini akan menghapus <strong>SEMUA</strong> voucher yang sesuai dengan kriteria paket di
                            bawah ini dari Database dan Mikrotik.
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Nama Paket</label>
                            <select name="profile_name" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                {{-- Ambil list nama unik dari tabel transactions --}}
                                @foreach (\App\Models\Transaction::select('profile_name')->distinct()->get() as $p)
                                    <option value="{{ $p->profile_name }}">{{ $p->profile_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Target Hapus</label>
                            <select name="status" class="form-select">
                                <option value="all">Semua (Terpakai & Belum)</option>
                                <option value="unused">Hanya Stok Belum Terpakai</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger fw-bold">Eksekusi Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JAVASCRIPT GABUNGAN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- LOGIKA CHECKBOX ---
            const checkAll = document.getElementById('checkAll');
            const checkItems = document.querySelectorAll('.check-item');
            const btnDeleteSelected = document.getElementById('btnDeleteSelected');

            const toggleButton = () => {
                const anyChecked = document.querySelectorAll('.check-item:checked').length > 0;
                if (anyChecked) {
                    btnDeleteSelected.classList.remove('d-none');
                } else {
                    btnDeleteSelected.classList.add('d-none');
                }
            };

            if (checkAll) {
                checkAll.addEventListener('change', function() {
                    checkItems.forEach(item => {
                        item.checked = this.checked;
                    });
                    toggleButton();
                });
            }

            checkItems.forEach(item => {
                item.addEventListener('change', toggleButton);
            });
        });

        // --- FUNGSI COPY CLIPBOARD ---
        function copyToClipboard(elementId) {
            var copyText = document.getElementById(elementId);
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            // Opsional: alert("Kode disalin!"); 
        }
    </script>

@endsection
