<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Router;
use App\Models\HotspotProfile;
use RouterOS\Client;
use RouterOS\Query;
use Illuminate\Support\Facades\Log;

class HotspotProfileController extends Controller
{
    public function index()
    {
        $routerId = session('router_id');
        $router = Router::find($routerId);
        $profiles = HotspotProfile::where('router_id', $routerId)->get();

        $pools = [];
        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                    'timeout' => 3,
                ]);
                $pools = $client->query(new Query('/ip/pool/print'))->read();
            } catch (\Exception $e) {
            }
        }

        return view('profiles.index', compact('profiles', 'pools'));
    }

    // --- FUNCTION BARU DITAMBAHKAN DI SINI ---
    public function create()
    {
        $routerId = session('router_id');
        $router = Router::find($routerId);

        // Ambil data Pool agar bisa dipilih di form (Opsional, tapi praktik yang baik)
        $pools = [];
        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                    'timeout' => 3,
                ]);
                $pools = $client->query(new Query('/ip/pool/print'))->read();
            } catch (\Exception $e) {
                // Abaikan error koneksi saat load form
            }
        }

        return view('profiles.create', compact('pools'));
    }
    // ------------------------------------------

    public function store(Request $request)
    {
        // 1. VALIDASI
        $request->validate([
            'name' => 'required',
            'shared_users' => 'required|numeric',
            'rate_limit' => 'nullable',
            'price' => 'required|numeric',
            'validity' => 'nullable|string',
            'limit_uptime' => 'nullable|string',
            'expired_mode' => 'nullable', // Ubah jadi nullable agar tidak error jika kosong
            'address_pool' => 'nullable',
        ]);

        $routerId = session('router_id');
        $router = Router::find($routerId);

        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port
            ]);

            // --- 2. MENYIAPKAN SCRIPT EXPIRED (Disederhanakan) ---
            $onLoginScript = "";

            // Hanya buat script jika Validity diisi DAN Expired Mode dipilih
            if ($request->validity && $request->expired_mode && $request->expired_mode != 'none') {
                $validity = $request->validity;
                $mode = $request->expired_mode;

                // Tentukan Command Scheduler
                $schCmd = "";
                if ($mode == 'remove' || $mode == 'rem_record') {
                    $schCmd = "/ip hotspot user remove [find name=\$user]; /sys sch rem [find name=\$user]";
                } elseif ($mode == 'notice' || $mode == 'ntc_remove') {
                    $schCmd = "/ip hotspot user set [find name=\$user] limit-uptime=1s; /ip hotspot active remove [find user=\$user]; /sys sch rem [find name=\$user]";
                }

                // Script On-Login (Perhatikan spasi dan kutip)
                // Menggunakan teknik penulisan script yang lebih aman untuk API
                if ($schCmd) {
                    $onLoginScript = "{ :local w \$user; :if ([/sys sch find name=\$w]=\"\") do={ /sys sch add name=\$w interval={$validity} on-event=\"{$schCmd}\" } }";
                }
            }

            // --- 3. MENYIAPKAN QUERY ---
            $query = (new Query('/ip/hotspot/user/profile/add'))
                ->equal('name', $request->name)
                ->equal('shared-users', (string)$request->shared_users); // Cast ke string

            if (!empty($onLoginScript)) {
                $query->equal('on-login', $onLoginScript);
            }

            if ($request->rate_limit) {
                $query->equal('rate-limit', $request->rate_limit);
            }

            // Handle Address Pool
            if ($request->address_pool && $request->address_pool !== 'none') {
                $query->equal('address-pool', $request->address_pool);
            }

            // --- 4. EKSEKUSI ---
            $response = $client->query($query)->read();

            // --- 5. CEK ERROR LEBIH TELITI ---

            // Cek Error Trap (Mikrotik menolak keras)
            if (isset($response['!trap'])) {
                throw new \Exception("Mikrotik Error: " . ($response['!trap'][0]['message'] ?? 'Unknown Error'));
            }

            // Cek apakah response kosong (biasanya sukses) atau ada 'ret'
            // Kadang routeros-api mengembalikan array kosong [] jika sukses
            // Jadi kita hanya throw error jika ada struktur error spesifik

            // --- 6. SIMPAN KE DATABASE (Hanya jika lolos try di atas) ---
            HotspotProfile::create([
                'router_id' => $routerId,
                'name' => $request->name,
                'mikrotik_name' => $request->name, // Samakan
                'shared_users' => $request->shared_users,
                'rate_limit' => $request->rate_limit,
                'price' => $request->price,
                'validity' => $request->validity,
                'limit_uptime' => $request->limit_uptime,
                'expired_mode' => $request->expired_mode ?? 'none',
                'address_pool' => ($request->address_pool === 'none') ? null : $request->address_pool,
            ]);

            return back()->with('success', 'Paket Berhasil Dibuat di Mikrotik & Database!');
        } catch (\Exception $e) {
            // Log error untuk developer (bisa dicek di storage/logs/laravel.log)
            logger()->error("Gagal Buat Profile: " . $e->getMessage());

            return back()->with('error', 'GAGAL: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $profile = HotspotProfile::findOrFail($id);
        $router = Router::find(session('router_id'));

        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port
            ]);

            // Cari ID Mikrotik sebelum hapus
            $printRequest = (new Query('/ip/hotspot/user/profile/print'))->where('name', $profile->mikrotik_name);
            $result = $client->query($printRequest)->read();

            if (isset($result[0]['.id'])) {
                $removeRequest = (new Query('/ip/hotspot/user/profile/remove'))->equal('.id', $result[0]['.id']);
                $client->query($removeRequest)->read();
            }

            $profile->delete();
            return back()->with('success', 'Paket Dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Hapus: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $profile = HotspotProfile::findOrFail($id);
        return view('profiles.edit', compact('profile'));
    }

    // 2. PROSES UPDATE (DATABASE + MIKROTIK)
    public function update(Request $request, $id)
    {
        $profile = HotspotProfile::findOrFail($id);

        // A. Validasi
        $request->validate([
            'name' => 'required|string',
            'shared_users' => 'required|integer',
            'rate_limit' => 'nullable|string', // Contoh: 1M/1M
            'price' => 'required|numeric',
            'limit_uptime' => 'nullable|string',
            'validity' => 'nullable|string',   // Contoh: 1d
        ]);

        // B. Update ke Mikrotik (Penting!)
        $router = Router::find(session('router_id'));
        $oldName = $profile->name; // Simpan nama lama untuk pencarian

        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                ]);

                // 1. Cari Profile di Mikrotik pakai NAMA LAMA
                $printRequest = (new Query('/ip/hotspot/user/profile/print'))
                    ->where('name', $oldName);
                $mikrotikProfile = $client->query($printRequest)->read();

                if (isset($mikrotikProfile[0]['.id'])) {
                    // 2. Timpa dengan data BARU
                    $setRequest = (new Query('/ip/hotspot/user/profile/set'))
                        ->equal('.id', $mikrotikProfile[0]['.id'])
                        ->equal('name', $request->name)           // Update Nama
                        ->equal('rate-limit', $request->rate_limit) // Update Speed
                        ->equal('shared-users', $request->shared_users);

                    $client->query($setRequest)->read();
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal update Mikrotik: ' . $e->getMessage());
            }
        }

        // C. Update Database Lokal
        $profile->update([
            'name' => $request->name,
            'shared_users' => $request->shared_users,
            'rate_limit' => $request->rate_limit,
            'limit_uptime' => $request->limit_uptime,
            'price' => $request->price,
            'validity' => $request->validity,
        ]);

        return redirect()->route('profiles.index')->with('success', 'Paket berhasil diperbarui!');
    }

    public function sync()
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

            $mikrotikProfiles = $client->query(new Query('/ip/hotspot/user/profile/print'))->read();

            foreach ($mikrotikProfiles as $mp) {
                if (($mp['name'] ?? '') == 'default') continue;

                HotspotProfile::updateOrCreate(
                    ['router_id' => $routerId, 'mikrotik_name' => $mp['name']],
                    [
                        'name' => $mp['name'],
                        'shared_users' => $mp['shared-users'] ?? '1',
                        'rate_limit' => $mp['rate-limit'] ?? null,
                        'limit_uptime' => $mp['limit-uptime'] ?? null,
                        'address_pool' => $mp['address-pool'] ?? null,
                    ]
                );
            }

            return back()->with('success', 'Sinkronisasi Berhasil!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Sync: ' . $e->getMessage());
        }
    }
}
