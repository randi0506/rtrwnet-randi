<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    // Kita gunakan tabel 'transactions' sebagai riwayat voucher
    protected $guarded = [];

    // Relasi ke Router (Opsional, buat jaga-jaga)
    public function router()
    {
        return $this->belongsTo(Router::class);
    }
}