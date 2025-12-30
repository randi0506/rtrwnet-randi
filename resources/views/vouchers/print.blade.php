<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Voucher - {{ $batch_id }}</title>
    <style>
        /* Reset CSS agar hemat tinta & kertas */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Courier New', monospace; /* Font monospace agar rapi */
            font-size: 12px;
            color: #000;
        }
        
        /* Container utama selebar kertas thermal 58mm */
        .ticket-container {
            width: 58mm; 
            margin: 0 auto;
        }

        .voucher {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 2px dashed #000; /* Garis potong */
        }

        .header {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .dns {
            text-align: center;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .content {
            text-align: center;
        }

        .price-tag {
            font-weight: bold;
            font-size: 14px;
            margin: 5px 0;
        }

        .code-box {
            border: 2px solid #000;
            padding: 5px;
            font-weight: bold;
            font-size: 18px; /* Kode dibuat besar */
            margin: 5px 0;
            display: inline-block;
        }

        .info {
            font-size: 10px;
        }

        /* Trik agar tombol print tidak ikut tercetak */
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()"> {{-- Otomatis muncul dialog print saat dibuka --}}

    {{-- Tombol Kembali (Hilang saat diprint) --}}
    <div class="no-print" style="position: fixed; top: 10px; right: 10px; text-align: right;">
        <a href="{{ route('vouchers.index') }}" style="background: #ccc; padding: 5px 10px; text-decoration: none; color: black; border-radius: 5px; font-family: sans-serif;">Kembali</a>
    </div>

    <div class="ticket-container">
        @foreach($vouchers as $v)
        <div class="voucher">
            {{-- Header Struk --}}
            <div class="header">WIFI VOUCHER</div>
            <div class="dns">Login: {{ $dnsName }}</div>
            
            <div class="content">
                {{-- Nama Paket --}}
                <div class="info">{{ $v->profile_name }}</div>
                
                {{-- Harga --}}
                <div class="price-tag">Rp {{ number_format($v->price, 0, ',', '.') }}</div>

                {{-- Kode Voucher --}}
                <div>Kode Login:</div>
                <div class="code-box">{{ $v->username }}</div>
                
                {{-- Jika Password beda dengan Username, tampilkan --}}
                @if($v->username != $v->password)
                    <div>Pass: {{ $v->password }}</div>
                @endif

                {{-- Validity (Ambil dari HotspotProfile jika ada relasi, atau manual) --}}
                {{-- Karena di transaction kita tidak simpan validity text, bisa diabaikan atau ambil via relasi --}}
                <div class="info">Berlaku di semua area hotspot</div>
            </div>
            
            <div class="dns" style="margin-top: 5px;">Terima Kasih</div>
        </div>
        @endforeach
    </div>

</body>
</html>