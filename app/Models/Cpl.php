<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cpl extends Model
{
    protected $fillable = [
        'kode_cpl',
        'kategori',
        'referensi_sndikti',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function profilLulusans(): BelongsToMany
    {
        return $this->belongsToMany(ProfilLulusan::class, 'cpl_pl_mappings')
            ->withPivot('bobot')
            ->withTimestamps();
    }

    public function bahanKajians(): BelongsToMany
    {
        return $this->belongsToMany(BahanKajian::class, 'cpl_bk_mappings')
            ->withTimestamps();
    }
}
