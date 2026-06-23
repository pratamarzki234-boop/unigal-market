<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJasaTable extends Migration
{
    public function up()
    {
        Schema::create('jasa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->enum('kategori', ['IT', 'Desain', 'Edukasi', 'Bisnis', 'Video', 'Lainnya']);
            $table->decimal('harga', 15, 2);
            $table->string('estimasi_waktu')->nullable();
            $table->integer('maks_revisi')->default(1);
            $table->text('deskripsi')->nullable();
            $table->string('portofolio')->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->enum('status', ['draft', 'pending', 'aktif', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jasa');
    }
}