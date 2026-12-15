<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->unsignedBigInteger('harga')->default(0);
            $table->text('deskripsi')->nullable();

            $table->string('penulis', 100)->nullable()->change();
            $table->string('penerbit', 100)->nullable()->change();
            $table->year('tahun_terbit')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['harga', 'deskripsi']);
        });
    }
};