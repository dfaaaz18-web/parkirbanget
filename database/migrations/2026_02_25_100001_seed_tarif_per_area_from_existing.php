<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $areaIds = DB::table('tb_area_parkir')->pluck('id_area');
        $existing = DB::table('tb_tarif')->select('id_area', 'jenis_kendaraan', 'tarif_per_jam')->get();

        foreach ($areaIds as $id_area) {
            foreach (['motor', 'mobil'] as $jenis) {
                $ada = DB::table('tb_tarif')->where('id_area', $id_area)->where('jenis_kendaraan', $jenis)->exists();
                if ($ada) {
                    continue;
                }
                $contoh = $existing->where('jenis_kendaraan', $jenis)->first();
                $tarif_per_jam = $contoh ? (float) $contoh->tarif_per_jam : 5000;
                DB::table('tb_tarif')->insert([
                    'id_area' => $id_area,
                    'jenis_kendaraan' => $jenis,
                    'tarif_per_jam' => $tarif_per_jam,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Optional: hapus tarif yang id_area bukan yang pertama (jika ingin rollback penuh, bisa kosongkan)
    }
};
