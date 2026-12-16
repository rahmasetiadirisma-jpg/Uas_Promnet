
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();

            // Data pelanggan
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->text('catatan')->nullable();

            // Data menu yang dipesan
            $table->foreignId('buku_id')
                ->nullable()
                ->constrained('buku')
                ->nullOnDelete();

            $table->string('nama_menu', 150);
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedInteger('jumlah');
            $table->unsignedBigInteger('total_harga');

            // Status pesanan
            $table->string('status')->default('Menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
