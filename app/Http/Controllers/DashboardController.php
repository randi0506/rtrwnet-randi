<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Router;
use App\Models\HotspotProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RouterOS\Client;
use RouterOS\Query;

class DashboardController extends Controller
{
    public function index()
    {
        $routerId = session('router_id');
        $router = Router::find($routerId);

        // --- BAGIAN 1: DATA KEUANGAN (DATABASE) ---
        $incomeToday = Transaction::where('router_id', $routerId)
            ->whereNotNull('realized_at')
            ->whereDate('realized_at', Carbon::today())
            ->sum('price');

        $incomeMonth = Transaction::where('router_id', $routerId)
            ->whereNotNull('realized_at')
            ->whereMonth('realized_at', Carbon::now()->month)
            ->whereYear('realized_at', Carbon::now()->year)
            ->sum('price');

        $stockValue = Transaction::where('router_id', $routerId)
            ->whereNull('realized_at')
            ->sum('price');

        // --- TAMBAHAN: AMBIL LIST PROFIL UNTUK FILTER DI MODAL ---
        $profiles = HotspotProfile::where('router_id', $routerId)->get();

        // Data Grafik
        $chartData = Transaction::where('router_id', $routerId)
            ->whereNotNull('realized_at')
            ->whereMonth('realized_at', Carbon::now()->month)
            ->whereYear('realized_at', Carbon::now()->year)
            ->select(DB::raw('DATE(realized_at) as date'), DB::raw('SUM(price) as total'))
            ->groupBy('date')->orderBy('date', 'ASC')->get();

        $chartLabels = [];
        $chartValues = [];
        $daysInMonth = Carbon::now()->daysInMonth;
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dateCheck = Carbon::now()->format('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
            $found = $chartData->firstWhere('date', $dateCheck);
            $chartLabels[] = (string) $i;
            $chartValues[] = $found ? $found->total : 0;
        }

        // --- BAGIAN 2: DATA SYSTEM MIKROTIK (API) ---
        $resources = [];
        $hotspotActive = 0;
        $identity = 'Unknown';

        try {
            $client = new Client([
                'host' => $router->host,
                'user' => $router->username,
                'pass' => $router->password,
                'port' => (int) $router->port,
                'timeout' => 2,
            ]);

            // Ambil Resource (CPU, Mem)
            $res = $client->query(new Query('/system/resource/print'))->read();
            $resources = $res[0] ?? [];

            // Ambil User Aktif
            $active = $client->query(new Query('/ip/hotspot/active/print'))->read();
            $hotspotActive = count($active);

            // Ambil Identity
            $ident = $client->query(new Query('/system/identity/print'))->read();
            $identity = $ident[0]['name'] ?? 'Mikrotik';
        } catch (\Exception $e) {
            // Jika mikrotik off, biarkan kosong agar dashboard tetap jalan
        }

        // --- KIRIM SEMUA KE VIEW ---
        return view('dashboard.index', compact(
            'router',
            'incomeToday',
            'incomeMonth',
            'stockValue',
            'chartLabels',
            'chartValues',
            'resources',
            'hotspotActive',
            'identity',
            'profiles' // <-- Tambahan Data Mikrotik
        ));
    }

    public function getIncomeData(Request $request)
    {
        $routerId = session('router_id');
        
        $query = Transaction::where('router_id', $routerId)
                    ->whereNotNull('realized_at') // Hanya yang sudah laku
                    ->orderBy('realized_at', 'desc');

        // Filter Tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('realized_at', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }

        // Filter Jenis Paket
        if ($request->profile_name && $request->profile_name != 'all') {
            $query->where('profile_name', $request->profile_name);
        }

        $data = $query->get();

        // Hitung Total dari hasil filter
        $totalSum = $data->sum('price');

        return response()->json([
            'data' => $data,
            'total' => number_format($totalSum, 0, ',', '.')
        ]);
    }
}
