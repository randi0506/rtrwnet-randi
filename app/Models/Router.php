<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Router extends Model
{
    use HasFactory;
    
    protected $table = 'routers';
    protected $guarded = []; // Izinkan semua kolom diisi massal
}