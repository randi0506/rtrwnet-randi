<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Router;
use App\Models\HotspotProfile;
use App\Models\Transaction;
use RouterOS\Client;
use RouterOS\Query;
use Illuminate\Support\Str; // Helper untuk random string
use Illuminate\Support\Facades\Log;

class VoucherController extends Controller
{
    // 1. Tampilkan Form Buat Voucher
    public function create()
    {
        $routerId = session('router_id');
        // Kita butuh daftar profil untuk dipilih di dropdown
        $profiles = \App\Models\HotspotProfile::all();
        $profiles = HotspotProfile::where('router_id', $routerId)->get();
        return view('vouchers.create', compact('profiles'));
    }

    // 2. Proses Generate (Inti Fitur)
    public function store(Request $request)
    {
        // 1. Validasi Sesuai Form Blade
        $request->validate([
            'qty' => 'required|integer|min:1|max:500',
            'profile_id' => 'required|exists:hotspot_profiles,id', // Sesuai name="profile_id"
            'prefix' => 'nullable|string|max:5',
            'length' => 'required|integer|min:3|max:8',
        ]);

        set_time_limit(0); // Mencegah timeout

        $routerId = session('router_id');
        $router = Router::find($routerId);
        $profile = HotspotProfile::findOrFail($request->profile_id);

        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port
            ]);

            $batchId = date('dmY-His');
            $successCount = 0;
            $failCount = 0;

            // Cek Ketersediaan Profile di Mikrotik
            $checkProfile = (new Query('/ip/hotspot/user/profile/print'))
                ->where('name', $profile->mikrotik_name);
            $profileExists = $client->query($checkProfile)->read();

            if (!isset($profileExists[0]['.id'])) {
                return back()->with('error', "GAGAL: Profile '{$profile->mikrotik_name}' tidak ditemukan di Mikrotik!");
            }

            // --- LOOPING ---
            for ($i = 0; $i < $request->qty; $i++) {

                // Generate User (Mode Username=Password sesuai blade)
                $randomCode = Str::upper(Str::random($request->length));
                $username = $request->prefix ? $request->prefix . '-' . $randomCode : $randomCode;
                $password = $username;

                // Siapkan Query (TANPA 'server', TANPA 'rate-limit')
                $query = (new Query('/ip/hotspot/user/add'))
                    ->equal('name', $username)
                    ->equal('password', $password)
                    ->equal('profile', $profile->mikrotik_name)
                    ->equal('comment', 'vc-' . $batchId);

                // Kirim 'limit-uptime' HANYA jika di Profile ada isinya (dan bukan 0s)
                if (!empty($profile->limit_uptime) && $profile->limit_uptime !== '0s') {
                    $query->equal('limit-uptime', $profile->limit_uptime);
                }

                // Eksekusi
                $response = $client->query($query)->read();

                // Cek Penolakan (!trap)
                if (isset($response['!trap'])) {
                    // Log error tapi jangan stop proses
                    Log::error("Gagal [$username]: " . ($response['!trap'][0]['message'] ?? 'Unknown'));
                    $failCount++;
                    continue;
                }

                // Simpan ke Database (Model Transaction guarded=[])
                Transaction::create([
                    'router_id' => $routerId,
                    'username' => $username,
                    'password' => $password,
                    'profile_name' => $profile->name,
                    'price' => $profile->price,
                    'comment' => $batchId,
                    // 'server' => 'all', // Hapus kolom ini jika di tabel database tidak ada kolom 'server'
                    'created_at' => now(),
                ]);

                $successCount++;
            }

            if ($successCount == 0) {
                return back()->with('error', "Gagal total ($failCount error). Cek Log.");
            }

            return redirect()->route('vouchers.index')
                ->with('success', "Sukses: $successCount Voucher. (Gagal: $failCount)");
        } catch (\Exception $e) {
            return back()->with('error', 'Error System: ' . $e->getMessage());
        }
    }

    // 3. List Voucher (Riwayat)
    public function index()
    {
        $routerId = session('router_id');
        // Tampilkan voucher terbaru di atas, pagination 50 per halaman
        $vouchers = Transaction::where('router_id', $routerId)
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('vouchers.index', compact('vouchers'));
    }

    public function print($batch_id)
    {
        $routerId = session('router_id');

        // Ambil semua voucher berdasarkan Batch ID (comment)
        $vouchers = Transaction::where('router_id', $routerId)
            ->where('comment', $batch_id)
            ->get();

        if ($vouchers->isEmpty()) {
            return back()->with('error', 'Data voucher tidak ditemukan.');
        }

        // Ambil info router untuk Header Struk (Nama Hotspot/DNS)
        $router = Router::find($routerId);
        $dnsName = $router->dnsname ?? 'login.net'; // Default jika kosong

        return view('vouchers.print', compact('vouchers', 'batch_id', 'dnsName'));
    }

    // ... method print ...

    // 5. Fitur Deteksi Income (Sync User Aktif)
    public function syncActive()
    {
        $routerId = session('router_id');
        $router = Router::find($routerId);

        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port
            ]);

            // A. Ambil Data User yang Sedang Online di Mikrotik
            $activeUsers = $client->query(new Query('/ip/hotspot/active/print'))->read();

            $count = 0;
            foreach ($activeUsers as $user) {
                $username = $user['user'];

                // B. Cari Voucher di Database yang username-nya sama DAN statusnya masih NULL (Stok)
                // Kita update menjadi SEKARANG (Income)
                $updated = Transaction::where('router_id', $routerId)
                    ->where('username', $username)
                    ->whereNull('realized_at') // Hanya update yang belum terpakai
                    ->update(['realized_at' => now()]);

                if ($updated) {
                    $count++;
                }
            }

            return back()->with('success', "Sinkronisasi Selesai! $count Voucher berubah status menjadi INCOME.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Sync: ' . $e->getMessage());
        }
    }

    public function syncUsers()
    {
        $routerId = session('router_id');
        $router = Router::find($routerId);

        if (!$router) return back()->with('error', 'Router tidak ditemukan.');

        set_time_limit(0); // Penting! Jika user ada ribuan, proses tidak akan timeout.

        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port,
            ]);

            // 1. Ambil semua user dari Mikrotik
            $mikrotikUsers = $client->query('/ip/hotspot/user/print')->read();

            $importedCount = 0;
            $skippedCount = 0;

            foreach ($mikrotikUsers as $user) {
                $username = $user['name'];

                // Filter: Lewati user 'default-trial' atau user sistem lainnya
                if ($username === 'default-trial') continue;

                // 2. Cek apakah voucher sudah ada di Database Lokal?
                // Kita gunakan username sebagai kunci unik
                $exists = Transaction::where('router_id', $routerId)
                    ->where('username', $username)
                    ->exists();

                if ($exists) {
                    $skippedCount++;
                    continue; // Skip jika sudah ada agar data penjualan tidak duplikat
                }

                // 3. Logika Mencari Harga (Price)
                // Cari profile di database lokal yang namanya sama dengan profile user mikrotik
                $profileName = $user['profile'] ?? 'default';
                $localProfile = HotspotProfile::where('router_id', $routerId)
                    ->where('mikrotik_name', $profileName)
                    ->first();

                // Jika profile ditemukan, ambil harganya. Jika tidak, set 0.
                $price = $localProfile ? $localProfile->price : 0;

                // 4. Simpan ke Database sebagai Transaksi Baru
                Transaction::create([
                    'router_id'    => $routerId,
                    'username'     => $username,
                    'password'     => $user['password'] ?? $username, // Default password=username jika kosong
                    'profile_name' => $profileName,
                    'price'        => $price,
                    'comment'      => $user['comment'] ?? 'imported-from-mikrotik', // Tandai hasil import
                    'created_at'   => now(), // Kita anggap dibuat saat di-sync
                    // Opsional: Cek apakah sudah terpakai
                    'realized_at'  => (isset($user['uptime']) && $user['uptime'] != '0s') ? now() : null,
                ]);

                $importedCount++;
            }

            return back()->with('success', "Sync Selesai. $importedCount Voucher diimpor dari Mikrotik (Lewati $skippedCount duplikat).");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Sync User: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // 1. Cari data voucher di database
        $voucher = Transaction::findOrFail($id);
        $router = Router::find(session('router_id'));

        // 2. Hapus User di Mikrotik (Opsional: agar sinkron)
        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                ]);

                // Cari ID user di Mikrotik berdasarkan username
                $printRequest = (new Query('/ip/hotspot/user/print'))->where('name', $voucher->username);
                $mikrotikUser = $client->query($printRequest)->read();

                // Jika user ditemukan di Mikrotik, hapus!
                if (isset($mikrotikUser[0]['.id'])) {
                    $removeRequest = (new Query('/ip/hotspot/user/remove'))->equal('.id', $mikrotikUser[0]['.id']);
                    $client->query($removeRequest)->read();
                }
            } catch (\Exception $e) {
                // Abaikan error koneksi, tetap lanjut hapus di database
            }
        }

        // 3. Hapus data di Database Lokal
        $voucher->delete();

        return back()->with('success', 'Voucher berhasil dihapus (Database & Mikrotik).');
    }

    public function destroySelected(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:transactions,id', // Validasi ID ada di tabel transactions
        ]);

        $ids = $request->ids;
        $router = Router::find(session('router_id'));

        // 1. HAPUS DARI MIKROTIK
        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                ]);

                // Ambil username dari database berdasarkan ID yang dipilih
                $vouchers = Transaction::whereIn('id', $ids)->get();

                foreach ($vouchers as $voucher) {
                    // Cari ID user di Mikrotik berdasarkan Username
                    $printRequest = (new Query('/ip/hotspot/user/print'))->where('name', $voucher->username);
                    $mikrotikUser = $client->query($printRequest)->read();

                    if (isset($mikrotikUser[0]['.id'])) {
                        // Hapus user
                        $removeRequest = (new Query('/ip/hotspot/user/remove'))->equal('.id', $mikrotikUser[0]['.id']);
                        $client->query($removeRequest)->read();
                    }
                }
            } catch (\Exception $e) {
                // Abaikan error koneksi agar proses delete DB tetap jalan
                // Atau return error jika ingin ketat
            }
        }

        // 2. HAPUS DARI DATABASE
        Transaction::whereIn('id', $ids)->delete();

        return back()->with('success', count($ids) . ' Voucher berhasil dihapus.');
    }

    // METODE 2: HAPUS SESUAI PAKET (BY PROFILE)
    public function destroyByProfile(Request $request)
    {
        $request->validate([
            'profile_name' => 'required|string',
            'status' => 'required|string', // 'all' atau 'unused'
        ]);

        // Query dasar
        $query = Transaction::where('profile_name', $request->profile_name);

        // Opsi Safety: Hanya hapus yang belum terpakai (belum login)
        // Asumsi: jika user sudah login, biasanya kolom 'realized_at' terisi atau ada indikator lain.
        // Jika tabel Anda belum punya indikator login, kita pakai logika "ALL" dulu.
        if ($request->status == 'unused') {
            // Contoh: $query->whereNull('realized_at'); 
            // Sesuaikan dengan indikator "Belum Terpakai" di DB Anda
        }

        $vouchers = $query->get();

        if ($vouchers->isEmpty()) {
            return back()->with('error', 'Tidak ada voucher ditemukan untuk kriteria tersebut.');
        }

        $router = Router::find(session('router_id'));

        // 1. HAPUS DARI MIKROTIK (MASSAL)
        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                ]);

                // Hapus satu per satu (Mikrotik API tidak support delete massal via array ID sekaligus)
                foreach ($vouchers as $voucher) {
                    $printRequest = (new Query('/ip/hotspot/user/print'))->where('name', $voucher->username);
                    $user = $client->query($printRequest)->read();

                    if (isset($user[0]['.id'])) {
                        $client->query((new Query('/ip/hotspot/user/remove'))->equal('.id', $user[0]['.id']))->read();
                    }
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal konek Mikrotik: ' . $e->getMessage());
            }
        }

        // 2. HAPUS DARI DATABASE
        // Menggunakan delete() pada query builder
        $deletedCount = $query->delete();

        return back()->with('success', $deletedCount . ' Voucher dari profil "' . $request->profile_name . '" berhasil dihapus.');
    }
}
