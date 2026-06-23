<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesananTable extends Migration
{
    public function up()
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembeli_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('jasa_id')->constrained('jasa')->onDelete('cascade');
        $table->decimal('harga', 15, 2);
        $table->enum('status', ['menunggu', 'selesai', 'dibatalkan'])->default('menunggu');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('pesanan');
    }
}