<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tb_area_parkir', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('tb_tarif', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('tb_user', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('tb_area_parkir', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('tb_tarif', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('tb_user', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};

