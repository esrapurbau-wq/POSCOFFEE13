<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_order');
            $table->foreignId('pelanggan_id')->constrained()->cascadeOnDeleteonDelete();
            $table->foreignId('karyawan_id')->constrained()->cascadeOnDeleteonDelete();
            $table->foreignId('meja_id')->constrained()->cascadeOnDeleteonDelete();
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
