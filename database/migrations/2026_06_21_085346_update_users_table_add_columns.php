<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->unique()->nullable()->after('email');
            $table->string('fakultas')->nullable();
            $table->string('prodi')->nullable();
            $table->integer('semester')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('telegram')->nullable();
            $table->text('bio')->nullable();
            $table->string('foto')->nullable();
            $table->enum('role', ['mahasiswa', 'admin'])->default('mahasiswa');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nim','fakultas','prodi','semester',
                'whatsapp','telegram','bio','foto','role','status'
            ]);
        });
    }
};