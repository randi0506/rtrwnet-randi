<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RTRW Monitor - Manajemen Hotspot Profesional</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
        }

        /* Dekorasi Background */
        .bg-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
            border-radius: 50%;
            top: -100px;
            left: -100px;
            z-index: -1;
        }

        /* Kartu Login Glassmorphism */
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-select, .form-control {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 12px 15px;
            border-radius: 12px;
        }

        .form-select:focus, .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #6366f1;
            color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-primary {
            background: linear-gradient(to right, #6366f1, #4f46e5);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(79, 70, 229, 0.5);
        }

        /* Modal Custom */
        .modal-content {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }
        .modal-header, .modal-footer {
            border-color: rgba(255, 255, 255, 0.1);
        }
        
        .feature-icon {
            width: 48px;
            height: 48px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #818cf8;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <div class="bg-glow"></div>

    <nav class="navbar navbar-expand-lg navbar-dark py-4">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">
                <i class="bi bi-hdd-network text-primary me-2"></i>RTRW Monitor
            </a>
            <div class="ms-auto d-none d-md-block">
                <span id="clock" class="badge bg-white text-dark py-2 px-3 rounded-pill fw-normal">
                    <i class="bi bi-clock me-1"></i> 00:00:00
                </span>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row align-items-center g-5">
            
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-4 lh-tight">
                    Kelola Jaringan & Voucher <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400" style="background: -webkit-linear-gradient(45deg, #818cf8, #22d3ee); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Lebih Efisien & Akurat
                    </span>
                </h1>
                <p class="lead text-white-50 mb-5">
                    Sistem manajemen terintegrasi untuk pengusaha RTRW Net. 
                    Pantau traffic, kelola stok voucher, dan analisis pendapatan dalam satu dashboard modern.
                </p>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Real-time Sync</h5>
                        <p class="text-white-50 small">Sinkronisasi data otomatis dengan Router MikroTik Anda.</p>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-icon">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Laporan Keuangan</h5>
                        <p class="text-white-50 small">Pencatatan otomatis dari stok ke pendapatan saat login.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="login-card">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Akses Dashboard</h4>
                        <p class="text-white-50 small">Pilih sesi router untuk mulai mengelola.</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success bg-success bg-opacity-25 border-0 text-white small">
                            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger bg-danger bg-opacity-25 border-0 text-white small">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('session.login') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Pilih Router</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 border-secondary text-white-50">
                                    <i class="bi bi-router"></i>
                                </span>
                                <select name="router_id" class="form-select border-start-0 ps-0" required>
                                    <option value="" selected disabled>-- Pilih Lokasi --</option>
                                    @foreach($routers as $r)
                                        <option value="{{ $r->id }}">
                                            {{ $r->session_name }} ({{ $r->host }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-plug me-2"></i> Sambungkan Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <p class="text-white-50 small mb-2">Belum ada router terdaftar?</p>
                        <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addRouterModal">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Router Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addRouterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-router-fill me-2"></i>Tambah Sesi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('routers.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Nama Sesi (Label)</label>
                            <input type="text" name="session_name" class="form-control" placeholder="Misal: Router Pusat" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-8">
                                <label class="form-label small text-white-50">IP Address / Host</label>
                                <input type="text" name="host" class="form-control" placeholder="192.168.88.1" required>
                            </div>
                            <div class="col-4">
                                <label class="form-label small text-white-50">Port API</label>
                                <input type="number" name="port" class="form-control" value="8728" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small text-white-50">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-white-50">Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Hotspot Name (Optional)</label>
                            <input type="text" name="hotspot_name" class="form-control" placeholder="Ex: net-wifi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50">DNS Name (Optional)</label>
                            <input type="text" name="dns_name" class="form-control" placeholder="Ex: login.net">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link text-white-50 text-decoration-none" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Router</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Jam Digital
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').innerHTML = 
                '<i class="bi bi-clock me-2"></i>' + now.toLocaleTimeString('id-ID');
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>