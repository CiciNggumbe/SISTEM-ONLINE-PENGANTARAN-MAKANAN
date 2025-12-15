<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->id('id_order');

            // FK KE CUSTOMER
            $table->unsignedBigInteger('id_customer');
            $table->foreign('id_customer')
                ->references('id_customer')->on('customers')
                ->onDelete('cascade');

            // FK KE MENU
            $table->unsignedBigInteger('id_menu');
            $table->foreign('id_menu')
                ->references('id_menu')->on('menus')
                ->onDelete('cascade');

            // FK KE SELLER
            $table->unsignedBigInteger('id_seller');
            $table->foreign('id_seller')
                ->references('id_seller')->on('sellers')
                ->onDelete('cascade');

            // DATA ORDER
            $table->integer('jumlah');
            $table->string('alamat');
            $table->integer('total_harga');
            $table->integer('biaya_pengiriman')->default(10000);
            $table->integer('biaya_layanan')->default(500);
            $table->integer('total_keseluruhan');

            $table->date('tanggal_order')->nullable();
            $table->string('status_order', 50)->default('waiting_payment');

            // TAMBAHAN BIAR TIDAK ERROR
            $table->string('status_kitchen', 50)->nullable();
            $table->string('metode_pembayaran', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
