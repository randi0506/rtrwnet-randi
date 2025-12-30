<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hotspot_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('router_id')->constrained('routers')->onDelete('cascade');
            $table->string('name');
            $table->string('mikrotik_name');

            // --- TAMBAHAN BARU (ADDRESS POOL) ---
            $table->string('address_pool')->nullable(); // <-- Sisipkan ini
            // ------------------------------------

            $table->string('shared_users')->default('1');
            $table->string('rate_limit')->nullable();
            $table->decimal('price', 10, 0)->default(0);

            // Fitur Validity & Uptime (Yang tadi sudah kita bahas)
            $table->string('validity')->nullable();
            $table->string('limit_uptime')->nullable();
            $table->enum('expired_mode', ['remove', 'notice', 'rem_record', 'ntc_remove'])->default('remove');
            $table->string('parent_queue')->nullable();

            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('hotspot_profiles');
    }
};
