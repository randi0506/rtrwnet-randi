<div class="d-flex flex-column flex-shrink-0 p-3 text-white" style="width: 250px; height: 100vh; background-color: #1e293b;position: fixed; top: 0; left: 0; z-index: 1050; overflow-y: auto;">
    
    {{-- CUSTOM CSS UNTUK SIDEBAR INI --}}
    <style>
        /* Base Nav Link Style */
        .nav-pills .nav-link {
            color: #cbd5e1; /* Abu terang */
            font-size: 0.95rem;
            padding: 10px 15px;
            margin-bottom: 4px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        /* Hover State */
        .nav-pills .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.08);
            transform: translateX(3px);
        }

        /* Active State (Ganti blok biru default dengan Gradient Modern) */
        .nav-pills .nav-link.active {
            color: #fff !important;
            background: linear-gradient(90deg, rgba(13, 110, 253, 0.25) 0%, rgba(13, 110, 253, 0.05) 100%);
            border-left: 3px solid #0d6efd;
            border-radius: 4px 8px 8px 4px; /* Sudut kiri kotak, kanan tumpul */
        }

        /* Icon Width fix agar teks rata */
        .nav-link i.fas {
            width: 25px;
            text-align: center;
        }

        /* Submenu Styling */
        .sub-nav-link {
            font-size: 0.85rem !important;
            padding-left: 10px !important;
            color: #94a3b8 !important; /* Abu lebih gelap untuk submenu */
        }
        .sub-nav-link:hover {
            color: #fff !important;
        }
        .sub-nav-link.active {
            color: #60a5fa !important; /* Biru muda teks */
            background: none !important;
            border-left: none !important;
            font-weight: bold;
        }
        
        /* Animasi Panah Dropdown */
        .nav-link[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
            transition: transform 0.3s;
        }
    </style>

    {{-- HEADER BRAND --}}
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-4 me-md-auto text-white text-decoration-none px-2 pt-2">
        <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
            <i class="fas fa-wifi fa-sm"></i>
        </div>
        <span class="fs-5 fw-bold">MikroManager</span>
    </a>
    
    <hr class="border-secondary opacity-25 mt-0 mb-3">

    <ul class="nav nav-pills flex-column mb-auto">

        {{-- 1. Dashboard --}}
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>

        {{-- 2. Dropdown Manajemen Hotspot --}}
        <li class="nav-item">
            {{-- Tombol Toggle --}}
            @php
                // Cek apakah ada route anak yang aktif untuk menjaga dropdown tetap terbuka dan highlight parent
                $isActiveHotspot = request()->routeIs('profiles.*') || request()->routeIs('vouchers.*') || request()->routeIs('members.*');
            @endphp

            <a href="#" class="nav-link {{ $isActiveHotspot ? 'text-white' : '' }} d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse" data-bs-target="#collapseHotspot" 
                aria-expanded="{{ $isActiveHotspot ? 'true' : 'false' }}">
                <span><i class="fas fa-network-wired me-2"></i> Hotspot</span>
                <i class="fas fa-chevron-down small transition-icon" style="font-size: 0.7rem;"></i>
            </a>

            {{-- Isi Dropdown --}}
            <div class="collapse {{ $isActiveHotspot ? 'show' : '' }}" id="collapseHotspot">
                <ul class="nav flex-column ms-3 mt-1 border-start border-secondary border-opacity-25 ps-2">

                    {{-- Sub: Paket Hotspot --}}
                    <li class="nav-item">
                        <a href="{{ route('profiles.index') }}"
                            class="nav-link sub-nav-link {{ request()->routeIs('profiles.*') ? 'active' : '' }} py-1">
                            <i class="fas fa-tags me-2 small"></i> Paket Hotspot
                        </a>
                    </li>

                    {{-- Sub: Kelola Voucher --}}
                    <li class="nav-item">
                        <a href="{{ route('vouchers.index') }}"
                            class="nav-link sub-nav-link {{ request()->routeIs('vouchers.index') ? 'active' : '' }} py-1">
                            <i class="fas fa-ticket-alt me-2 small"></i> Kelola Voucher
                        </a>
                    </li>

                    {{-- Sub: Generate Voucher --}}
                    <li class="nav-item w-100">
                        <a href="{{ route('vouchers.create') }}"
                            class="nav-link sub-nav-link {{ request()->routeIs('vouchers.create') ? 'active' : '' }} py-1">
                            <i class="fas fa-plus-circle me-2 small"></i> Generate Voucher
                        </a>
                    </li>

                    {{-- Sub: Member --}}
                    <li class="nav-item w-100">
                        <a href="{{ route('members.index') }}"
                            class="nav-link sub-nav-link {{ request()->routeIs('members.*') ? 'active' : '' }} py-1">
                            <i class="fas fa-users me-2 small"></i> Member Hotspot
                        </a>
                    </li>

                </ul>
            </div>
        </li>

    </ul>

    <hr class="border-secondary opacity-25">

    {{-- Footer Logout --}}
    <div class="dropdown px-2">
        <a href="{{ route('session.logout') }}" class="d-flex align-items-center text-white text-decoration-none nav-link p-0 hover-danger">
            <i class="fas fa-sign-out-alt me-2 text-danger"></i> 
            <span class="fw-bold small text-uppercase ls-1">Logout</span>
        </a>
    </div>
</div>