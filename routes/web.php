<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RouterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HotspotProfileController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\MemberController;
use App\Models\Router;
use RouterOS\Client;
use RouterOS\Query;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Group Guest (Halaman Login & Koneksi Router)
// Diakses saat user belum memilih/konek ke router
Route::middleware(['guest'])->group(function () {
    Route::get('/', [RouterController::class, 'index'])->name('login');
    Route::post('/connect', [RouterController::class, 'login'])->name('session.login');
    Route::post('/routers', [RouterController::class, 'store'])->name('routers.store');
});

// 2. Group Auth (Halaman Kelola Hotspot)
// Diakses setelah router terkoneksi (Session router_id ada)
Route::middleware(['check.mikrotik'])->group(function () {

    // A. Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Tambahkan ini di bawah route dashboard yang sudah ada
    Route::get('/dashboard/income-data', [DashboardController::class, 'getIncomeData'])->name('dashboard.income_data');
    Route::get('/logout', [RouterController::class, 'logout'])->name('session.logout');

    // B. Manajemen Profil (Paket Hotspot)
    Route::resource('profiles', HotspotProfileController::class);
    Route::post('/profiles/sync/now', [HotspotProfileController::class, 'sync'])->name('profiles.sync');

    Route::get('/vouchers/print/{batch_id}', [VoucherController::class, 'print'])->name('vouchers.print');
    Route::post('/vouchers/sync-active', [VoucherController::class, 'syncActive'])->name('vouchers.syncActive');
    Route::post('/vouchers/sync-users', [VoucherController::class, 'syncUsers'])->name('vouchers.sync');
    // C. Manajemen Voucher (Generate, Print, Laporan)
    Route::delete('/vouchers/bulk-delete', [VoucherController::class, 'destroySelected'])->name('vouchers.bulk_delete');
    Route::delete('/vouchers/profile-delete', [VoucherController::class, 'destroyByProfile'])->name('vouchers.profile_delete');
    Route::resource('vouchers', VoucherController::class);
    Route::resource('members', MemberController::class);

    // Route khusus untuk tombol enable/disable
    Route::post('members/{id}/toggle', [MemberController::class, 'toggleStatus'])->name('members.toggle');
});

Route::get('/debug-write', function () {
    $router = Router::first(); // Ambil router pertama

    echo "<h3>Mencoba MENULIS data ke Router: " . $router->host . "</h3>";

    try {
        $client = new Client([
            'host' => $router->host,
            'user' => $router->username,
            'pass' => $router->password,
            'port' => (int) $router->port,
        ]);

        // KITA COBA BUAT PROFIL DUMMY (Sangat Sederhana)
        // Tanpa script, tanpa pool, tanpa limit. Hanya Nama.
        $query = (new Query('/ip/hotspot/user/profile/add'))
            ->equal('name', 'TES_DARI_LARAVEL')
            ->equal('shared-users', '1');

        $response = $client->query($query)->read();

        // Cek Error Trap
        if (isset($response['!trap'])) {
            echo "<b style='color:red'>GAGAL KIRIM!</b><br>";
            echo "Pesan Error Mikrotik: " . $response['!trap'][0]['message'];
        } else {
            echo "<b style='color:green'>BERHASIL MENULIS!</b><br>";
            echo "Silakan cek di Winbox IP > Hotspot > User Profiles. Harusnya ada profil 'TES_DARI_LARAVEL'.";

            // Hapus lagi biar bersih (Opsional)
            // $client->query((new Query('/ip/hotspot/user/profile/remove'))->equal('.id', $response[0]['ret']))->read();
        }
    } catch (\Exception $e) {
        echo "Error Koneksi: " . $e->getMessage();
    }
});
