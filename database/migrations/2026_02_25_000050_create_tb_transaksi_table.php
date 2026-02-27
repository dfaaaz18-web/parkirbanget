<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tb_transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->unsignedBigInteger('id_kendaraan');
            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_keluar')->nullable();
            $table->unsignedInteger('durasi')->nullable(); // jam
            $table->decimal('biaya_total', 10, 2)->nullable();
            $table->enum('status', ['masuk', 'keluar'])->default('masuk');
            $table->unsignedBigInteger('id_user'); // petugas
            $table->unsignedBigInteger('id_area');
            $table->timestamps();

            $table->foreign('id_kendaraan')
                ->references('id_kendaraan')->on('tb_kendaraan')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_user')
                ->references('id_user')->on('tb_user')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_area')
                ->references('id_area')->on('tb_area_parkir')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->index('status');
            $table->index('waktu_masuk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
    }
};

