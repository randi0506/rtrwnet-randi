<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Router
            $table->foreignId('router_id')->constrained('routers')->onDelete('cascade');
            
            // Data Voucher
            $table->string('username')->index(); // Di-index biar pencarian cepat
            $table->string('password');
            
            // Data Snapshot (Disimpan statis agar jika profil asli dihapus, laporan tetap ada)
            $table->string('profile_name'); 
            $table->decimal('price', 15, 0); // Harga jual (Rupiah)
            
            // Batch ID (Kelompok Generate)
            $table->string('comment')->nullable()->index(); 
            
            // Status Penggunaan
            // Jika NULL = Stok, Jika Terisi = Terpakai
            $table->timestamp('realized_at')->nullable(); 
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};