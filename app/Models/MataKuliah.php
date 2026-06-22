<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataKuliah extends Model
{
    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'semester',
        'jenis',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sks' => 'integer',
        'semester' => 'integer',
    ];

    public function bahanKajians(): BelongsToMany
    {
        return $this->belongsToMany(BahanKajian::class, 'mata_kuliah_bahan_kajian')
            ->withTimestamps();
    }

    public function cpmks()
    {
        return $this->hasMany(Cpmk::class);
    }
}
