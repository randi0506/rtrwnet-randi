<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Izinkan semua kolom diisi
    protected $guarded = ['id'];

    // Relasi: Setiap Member pasti punya 1 Paket (Profile)
    public function profile()
    {
        return $this->belongsTo(HotspotProfile::class, 'hotspot_profile_id');
    }
}