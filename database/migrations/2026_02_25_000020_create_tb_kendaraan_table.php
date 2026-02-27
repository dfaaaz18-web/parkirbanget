<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tb_kendaraan', function (Blueprint $table) {
            $table->id('id_kendaraan');
            $table->enum('jenis_kendaraan', ['motor', 'mobil']);
            $table->string('plat_kendaraan', 20);
            $table->string('warna', 50)->nullable();
            $table->string('pemilik_kendaraan', 100)->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')->on('tb_user')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->index('plat_kendaraan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kendaraan');
    }
};

