<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Router;
use App\Models\HotspotProfile;
use Illuminate\Http\Request;
use RouterOS\Client;
use RouterOS\Query;

class MemberController extends Controller
{
    // 1. TAMPILKAN LIST MEMBER
    public function index()
    {
        $members = Member::with('profile')->latest()->get();
        return view('members.index', compact('members'));
    }

    // 2. FORM TAMBAH MEMBER
    public function create()
    {
        // Kita butuh daftar paket untuk dipilih
        $profiles = HotspotProfile::all();
        return view('members.create', compact('profiles'));
    }

    // 3. PROSES SIMPAN (DATABASE + MIKROTIK)
    public function store(Request $request)
    {
        // A. Validasi Input
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:members,username|alpha_dash', // alpha_dash = huruf, angka, strip, underscore
            'password' => 'required',
            'hotspot_profile_id' => 'required|exists:hotspot_profiles,id',
        ]);

        // B. Ambil Data Router & Profile
        $router = Router::find(session('router_id'));
        $profile = HotspotProfile::find($request->hotspot_profile_id);

        if (!$router) {
            return back()->with('error', 'Router tidak ditemukan / Session habis.');
        }

        // C. SINKRONISASI KE MIKROTIK (ADD USER)
        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port,
            ]);

            // Buat User di Mikrotik
            // Kita beri comment "MEMBER" agar mudah dibedakan dengan Voucher di Winbox
            $addRequest = (new Query('/ip/hotspot/user/add'))
                ->equal('name', $request->username)
                ->equal('password', $request->password)
                ->equal('profile', $profile->name)
                ->equal('comment', 'MEMBER: ' . $request->name);

            $client->query($addRequest)->read();

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal konek ke Mikrotik: ' . $e->getMessage())->withInput();
        }

        // D. SIMPAN KE DATABASE LOKAL
        Member::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'username' => $request->username,
            'password' => $request->password,
            'hotspot_profile_id' => $request->hotspot_profile_id,
            'status' => 'active', // Default langsung aktif
            'expired_at' => now()->addMonth(), // Default expired 1 bulan dari sekarang
        ]);

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan ke Database & Mikrotik.');
    }

    // 4. FITUR UTAMA: TOGGLE STATUS (ENABLE / DISABLE)
    public function toggleStatus($id)
    {
        $member = Member::findOrFail($id);
        $router = Router::find(session('router_id'));

        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                ]);

                // Cari ID user di Mikrotik berdasarkan username
                $printRequest = (new Query('/ip/hotspot/user/print'))->where('name', $member->username);
                $mikrotikUser = $client->query($printRequest)->read();

                if (isset($mikrotikUser[0]['.id'])) {
                    $mikrotikID = $mikrotikUser[0]['.id'];

                    if ($member->status == 'active') {
                        // KASUS: MAU DIMATIKAN (DISABLE)
                        // 1. Perintah Disable User
                        $disableReq = (new Query('/ip/hotspot/user/disable'))->equal('.id', $mikrotikID);
                        $client->query($disableReq)->read();

                        // 2. Perintah Kick User Aktif (Agar langsung putus internetnya)
                        // Kita cari di tabel active, kalau ada, kita remove
                        $activeUser = $client->query((new Query('/ip/hotspot/active/print'))->where('user', $member->username))->read();
                        if(isset($activeUser[0]['.id'])) {
                             $kickReq = (new Query('/ip/hotspot/active/remove'))->equal('.id', $activeUser[0]['.id']);
                             $client->query($kickReq)->read();
                        }

                        $member->update(['status' => 'inactive']);
                        $msg = 'Member berhasil dinonaktifkan (Disable & Kick).';

                    } else {
                        // KASUS: MAU DIHIDUPKAN (ENABLE)
                        // 1. Perintah Enable User
                        $enableReq = (new Query('/ip/hotspot/user/enable'))->equal('.id', $mikrotikID);
                        $client->query($enableReq)->read();

                        $member->update(['status' => 'active']);
                        $msg = 'Member berhasil diaktifkan kembali.';
                    }
                } else {
                    return back()->with('error', 'User tidak ditemukan di Mikrotik. Mungkin sudah dihapus manual?');
                }

            } catch (\Exception $e) {
                return back()->with('error', 'Error Mikrotik: ' . $e->getMessage());
            }
        }

        return back()->with('success', $msg);
    }

    // 5. HAPUS MEMBER PERMANEN
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $router = Router::find(session('router_id'));

        // Hapus di Mikrotik dulu
        if ($router) {
            try {
                $client = new Client([
                    'host' => $router->host,
                    'user' => $router->username,
                    'pass' => $router->password,
                    'port' => (int) $router->port,
                ]);

                $printRequest = (new Query('/ip/hotspot/user/print'))->where('name', $member->username);
                $mikrotikUser = $client->query($printRequest)->read();

                if (isset($mikrotikUser[0]['.id'])) {
                    $removeRequest = (new Query('/ip/hotspot/user/remove'))->equal('.id', $mikrotikUser[0]['.id']);
                    $client->query($removeRequest)->read();
                }
            } catch (\Exception $e) {
                // Lanjut hapus DB meski error koneksi
            }
        }

        $member->delete();
        return back()->with('success', 'Data member dihapus permanen.');
    }
}