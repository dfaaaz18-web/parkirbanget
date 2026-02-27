<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tb_tarif', function (Blueprint $table) {
            $table->unsignedBigInteger('id_area')->nullable()->after('id_tarif');
        });

        $firstAreaId = DB::table('tb_area_parkir')->min('id_area');
        if ($firstAreaId) {
            DB::table('tb_tarif')->update(['id_area' => $firstAreaId]);
        }
        if ($firstAreaId) {
            DB::table('tb_tarif')->whereNull('id_area')->update(['id_area' => $firstAreaId]);
        }

        Schema::table('tb_tarif', function (Blueprint $table) {
            $table->dropUnique(['jenis_kendaraan']);
            $table->unique(['id_area', 'jenis_kendaraan']);
            $table->foreign('id_area')
                ->references('id_area')->on('tb_area_parkir')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tb_tarif', function (Blueprint $table) {
            $table->dropForeign(['id_area']);
            $table->dropUnique(['id_area', 'jenis_kendaraan']);
            $table->unique('jenis_kendaraan');
        });

        Schema::table('tb_tarif', function (Blueprint $table) {
            $table->dropColumn('id_area');
        });
    }
};
