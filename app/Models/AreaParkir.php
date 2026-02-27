<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AreaParkir extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tb_area_parkir';
    protected $primaryKey = 'id_area';

    protected $fillable = [
        'nama_area',
        'kapasitas',
        'status',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_area', 'id_area');
    }

    public function transaksiAktif(): HasMany
    {
        return $this->transaksi()->where('status', 'masuk');
    }

    public function getTerisiAttribute(): int
    {
        return $this->transaksiAktif()->count();
    }

    public function getSisaKapasitasAttribute(): int
    {
        return max(0, $this->kapasitas - $this->terisi);
    }

    public function tarif(): HasMany
    {
        return $this->hasMany(Tarif::class, 'id_area', 'id_area');
    }
}

