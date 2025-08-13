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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('jenis_barang_id')->references('id')->on('jenis_barangs')->onDelete('cascade');
            $table->foreignId('asal_barang_id')->references('id')->on('asal_barangs')->onDelete('cascade');
            $table->foreignId('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->foreignId('posisi_id')->references('id')->on('posisis')->onDelete('cascade');
            $table->string('nama');
            $table->string('barcode');
            $table->string('qty');
            $table->string('sn');
            $table->string('image');
            $table->string('keterangan');
            $table->enum('status', ['active', 'inactive']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
