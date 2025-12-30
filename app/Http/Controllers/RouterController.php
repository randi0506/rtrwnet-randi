<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Router;
use RouterOS\Client;
use RouterOS\Config;


class RouterController extends Controller
{
    // 1. Tampilkan Halaman Daftar Router (Login Page)
    public function index()
    {
        $routers = Router::all();
        return view('auth.login_router', compact('routers'));
    }

    // 2. Proses Login / Connect ke Router
    public function login(Request $request)
    {
        $request->validate([
            'router_id' => 'required|exists:routers,id',
        ]);

        $router = Router::find($request->router_id);

        try {
            // TEST KONEKSI KE MIKROTIK
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port,
                'timeout' => 5, // Timeout 5 detik agar tidak loading lama
            ]);

            // Jika berhasil connect (tidak masuk catch), simpan sesi
            session([
                'router_id' => $router->id,
                'router_name' => $router->session_name,
                'router_dns' => $router->dns_name
            ]);

            return redirect()->route('dashboard')->with('success', 'Terhubung ke ' . $router->session_name);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Konek: ' . $e->getMessage());
        }
    }

    // 3. Simpan Router Baru (Untuk Form Tambah)
    public function store(Request $request)
    {
        // Validasi input mirip field Mikhmon
        $data = $request->validate([
            'session_name' => 'required',
            'host' => 'required|ip',
            'username' => 'required',
            'password' => 'nullable',
            'port' => 'required|numeric',
            'hotspot_name' => 'nullable',
            'dns_name' => 'nullable',
        ]);

        Router::create($data);

        return back()->with('success', 'Data Router Disimpan!');
    }
    
    // 4. Logout dari Router
    public function logout()
    {
        session()->forget(['router_id', 'router_name', 'router_dns']);
        return redirect()->route('login');
    }
}