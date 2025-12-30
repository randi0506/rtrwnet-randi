<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotspotProfile extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Setiap Profile milik satu Router
    public function router()
    {
        return $this->belongsTo(Router::class);
    }
}