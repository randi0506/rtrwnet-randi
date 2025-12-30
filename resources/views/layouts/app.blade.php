<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MikroManager')</title>
    
    {{-- Bootstrap & CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Inter', sans-serif;
            margin: 0; 
            padding: 0;
            overflow-x: hidden;
        }

        /* STYLE KONTEN UTAMA */
        .main-content {
            /* KUNCI 1: Geser konten ke kanan sebesar lebar sidebar */
            margin-left: 250px; 
            
            /* KUNCI 2: Pastikan padding nyaman */
            padding: 30px;
            
            /* KUNCI 3: Tinggi minimal full layar */
            min-height: 100vh;
            
            transition: margin-left 0.3s;
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>

    {{-- BAGIAN 1: SIDEBAR --}}
    {{-- Pastikan tidak ada div wrapper yang membungkus @include ini dan div .main-content secara bersamaan dengan class d-flex --}}
    @include('layouts.sidebar')

    {{-- BAGIAN 2: KONTEN UTAMA --}}
    {{-- Ini harus sejajar (satu level) dengan sidebar, bukan di dalam sidebar --}}
    <main class="main-content">
        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @yield('scripts')
</body>
</html>