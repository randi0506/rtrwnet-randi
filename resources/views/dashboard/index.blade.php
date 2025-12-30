@extends('layouts.app')
@section('title', 'Dashboard Utama')

@section('content')
    {{-- CUSTOM STYLES UNTUK DASHBOARD INI --}}
    <style>
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.2rem;
        }

        .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
        .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
        .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }

        .progress-slim {
            height: 6px;
            border-radius: 10px;
            background-color: #e9ecef;
        }
    </style>

    <div class="container-fluid px-4 pb-5">

        {{-- SECTION 1: WELCOME & SYSTEM STATUS --}}
        <div class="row align-items-center mt-4 mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold text-dark mb-1">Dashboard Overview</h2>
                <p class="text-muted mb-0">Selamat datang, Admin. Berikut status jaringan Anda hari ini.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="d-inline-flex align-items-center bg-white px-3 py-2 rounded shadow-sm">
                    <span class="badge bg-success rounded-pill me-2 p-2"><i class="fas fa-check"></i></span>
                    <div class="text-start lh-1">
                        <small class="d-block text-muted" style="font-size: 10px;">SYSTEM STATUS</small>
                        <span class="fw-bold text-dark">Online</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: HARDWARE RESOURCES (INFO BAR) --}}
        <div class="card mb-4 bg-white">
            <div class="card-body py-3">
                <div class="row g-4 align-items-center text-center text-md-start">
                    {{-- Router Info --}}
                    <div class="col-md-3 border-end">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                            <div class="icon-shape bg-soft-primary me-3">
                                <i class="fas fa-server"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $identity }}</h6>
                                <small class="text-muted">{{ $resources['board-name'] ?? 'RouterBoard' }}</small>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Uptime --}}
                    <div class="col-md-2 border-end">
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">UPTIME</small>
                        <h6 class="mb-0 fw-bold">{{ $resources['uptime'] ?? '-' }}</h6>
                    </div>

                    {{-- CPU Load --}}
                    <div class="col-md-2 border-end">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">CPU</small>
                            <small class="fw-bold {{ ($resources['cpu-load'] ?? 0) > 80 ? 'text-danger' : 'text-primary' }}">{{ $resources['cpu-load'] ?? '0' }}%</small>
                        </div>
                        <div class="progress progress-slim">
                            <div class="progress-bar {{ ($resources['cpu-load'] ?? 0) > 80 ? 'bg-danger' : 'bg-primary' }}" 
                                 role="progressbar" style="width: {{ $resources['cpu-load'] ?? 0 }}%"></div>
                        </div>
                    </div>

                    {{-- Memory --}}
                    <div class="col-md-2 border-end">
                        @php
                            $freeMem = isset($resources['free-memory']) ? round($resources['free-memory'] / 1024 / 1024, 1) : 0;
                            // Asumsi total memory tidak dikirim, kita tampilkan Free saja atau buat logika persen jika ada total
                        @endphp
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-uppercase text-muted fw-bold" style="font-size: 10px;">FREE RAM</small>
                            <small class="fw-bold text-success">{{ $freeMem }} MB</small>
                        </div>
                        <div class="progress progress-slim">
                             {{-- Bar is green just for visual indicator --}}
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div> 
                        </div>
                    </div>

                    {{-- Active User --}}
                    <div class="col-md-3">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-end">
                            <div class="text-end me-3">
                                <h4 class="mb-0 fw-bold text-dark">{{ $hotspotActive }}</h4>
                                <small class="text-muted">User Online</small>
                            </div>
                            <div class="icon-shape bg-soft-info text-info rounded-circle">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: FINANCIAL STATS --}}
        <div class="row mb-4">
            {{-- Pendapatan Hari Ini --}}
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem;">Pendapatan Hari Ini</p>
                                <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($incomeToday, 0, ',', '.') }}</h3>
                                <div class="mt-2 text-success small">
                                    <i class="fas fa-arrow-up me-1"></i> Data Realtime
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="icon-shape bg-soft-success rounded-circle p-4">
                                    <i class="fas fa-coins fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pendapatan Bulan Ini --}}
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 border-start border-4 border-primary">
                    <div class="card-body position-relative">
                        <div class="row align-items-center">
                            <div class="col">
                                <p class="text-uppercase text-primary fw-bold mb-1" style="font-size: 0.75rem;">Bulan Ini ({{ date('F') }})</p>
                                <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($incomeMonth, 0, ',', '.') }}</h3>
                                <button class="btn btn-sm btn-link text-decoration-none px-0 mt-2" 
                                        data-bs-toggle="modal" data-bs-target="#incomeModal">
                                    Lihat Rincian <i class="fas fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                            <div class="col-auto">
                                <div class="icon-shape bg-primary text-white rounded-circle p-4 shadow-sm">
                                    <i class="fas fa-wallet fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aset Stok --}}
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem;">Estimasi Aset Voucher</p>
                                <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($stockValue, 0, ',', '.') }}</h3>
                                <div class="mt-2 text-warning small">
                                    <i class="fas fa-box me-1"></i> Stok Tersedia
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="icon-shape bg-soft-warning rounded-circle p-4">
                                    <i class="fas fa-ticket-alt fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 4: CHART --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-chart-area me-2 text-primary"></i>Tren Pendapatan</h6>
                        <select class="form-select form-select-sm w-auto border-0 bg-light" disabled>
                            <option>Bulan Ini</option>
                        </select>
                    </div>
                    <div class="card-body">
                        <div style="height: 350px; width: 100%;">
                            <canvas id="incomeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL FILTER & TABLE --}}
        <div class="modal fade" id="incomeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white border-0">
                        <h5 class="modal-title fw-bold"><i class="fas fa-file-invoice-dollar me-2"></i>Rincian Pendapatan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body bg-light">
                        {{-- Filter Card --}}
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold">Mulai</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white"><i class="fas fa-calendar"></i></span>
                                            <input type="date" id="filterStart" class="form-control" value="{{ date('Y-m-01') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold">Sampai</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white"><i class="fas fa-calendar"></i></span>
                                            <input type="date" id="filterEnd" class="form-control" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold">Paket</label>
                                        <select id="filterProfile" class="form-select form-select-sm">
                                            <option value="all">Semua Paket</option>
                                            @foreach ($profiles as $p)
                                                <option value="{{ $p->name }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 text-end mt-3">
                                        <button class="btn btn-primary btn-sm px-4 rounded-pill" onclick="loadIncomeData()">
                                            <i class="fas fa-filter me-1"></i> Terapkan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Result Table --}}
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light text-muted small text-uppercase">
                                            <tr>
                                                <th class="ps-4">Waktu</th>
                                                <th>User / Kode</th>
                                                <th>Paket</th>
                                                <th class="text-end pe-4">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody id="incomeTableBody" class="border-top-0">
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">
                                                    <i class="fas fa-search fa-2x mb-2 opacity-25"></i><br>
                                                    Klik "Terapkan" untuk melihat data.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between bg-white border-top-0">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape bg-soft-success rounded-circle me-2" style="width:35px; height:35px; font-size:1rem">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">TOTAL PENDAPATAN</small>
                                <span class="fw-bold text-dark fs-5">Rp <span id="modalTotalIncome">0</span></span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Setup Gradient untuk Chart agar terlihat modern
        var ctx = document.getElementById('incomeChart').getContext('2d');
        var gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(13, 110, 253, 0.3)'); // Warna Utama Transparan
        gradient.addColorStop(1, 'rgba(13, 110, 253, 0)');   // Pudar ke bawah

        var myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Pendapatan',
                    data: {!! json_encode($chartValues) !!},
                    backgroundColor: gradient,
                    borderColor: '#0d6efd',
                    borderWidth: 2,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0d6efd',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.4, // Kurva lebih smooth
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#000',
                        bodyColor: '#000',
                        borderColor: '#e9ecef',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { size: 11 } }
                    },
                    y: {
                        grid: { borderDash: [5, 5], color: '#e9ecef', drawBorder: false },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000) return 'Rp ' + (value/1000) + 'k';
                                return value;
                            },
                            font: { size: 11 },
                            padding: 10
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <script>
        // Logic Modal sama seperti sebelumnya, hanya styling loading yang diperbaiki
        var myModalEl = document.getElementById('incomeModal')
        myModalEl.addEventListener('show.bs.modal', function(event) {
            loadIncomeData();
        })

        function loadIncomeData() {
            let start = document.getElementById('filterStart').value;
            let end = document.getElementById('filterEnd').value;
            let profile = document.getElementById('filterProfile').value;

            let tbody = document.getElementById('incomeTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="spinner-border text-primary mb-2" role="status"></div>
                        <p class="text-muted small mb-0">Sedang mengambil data...</p>
                    </td>
                </tr>
            `;

            fetch(`{{ route('dashboard.income_data') }}?start_date=${start}&end_date=${end}&profile_name=${profile}`)
                .then(response => response.json())
                .then(res => {
                    let html = '';
                    if (res.data.length === 0) {
                        html = `<tr><td colspan="4" class="text-center py-5 text-muted">Tidak ada transaksi ditemukan.</td></tr>`;
                    } else {
                        res.data.forEach(item => {
                            let date = new Date(item.realized_at);
                            let dateStr = date.toLocaleDateString('id-ID', {day:'numeric', month:'short'}) + 
                                          ' <small class="text-muted">' + date.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'}) + '</small>';
                            let price = new Intl.NumberFormat('id-ID').format(item.price);

                            html += `
                            <tr>
                                <td class="ps-4">${dateStr}</td>
                                <td><span class="fw-bold text-dark">${item.username}</span></td>
                                <td><span class="badge bg-soft-primary text-primary rounded-pill px-3">${item.profile_name}</span></td>
                                <td class="text-end pe-4 fw-bold text-success">+ Rp ${price}</td>
                            </tr>
                        `;
                        });
                    }
                    tbody.innerHTML = html;
                    document.getElementById('modalTotalIncome').innerText = res.total;
                })
                .catch(error => {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger py-4">Gagal memuat data.</td></tr>';
                    console.error('Error:', error);
                });
        }
    </script>
@endsection