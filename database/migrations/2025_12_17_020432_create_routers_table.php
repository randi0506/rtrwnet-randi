<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('routers', function (Blueprint $table) {
            $table->id();
            // Field sesuai referensi Mikhmon
            $table->string('session_name'); // Nama Sesi (misal: dev-pkl)
            $table->string('host');         // IP Mikrotik
            $table->string('username');     // Username Mikrotik
            $table->string('password')->nullable(); // Password Mikrotik
            $table->integer('port')->default(8728); // Port API Default
            
            // Data Tambahan (Opsional sesuai gambar)
            $table->string('hotspot_name')->nullable(); // Nama Hotspot
            $table->string('dns_name')->nullable();     // DNS Name (login.net)
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('routers');
    }
};