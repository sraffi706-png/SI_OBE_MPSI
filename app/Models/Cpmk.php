<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cpmk extends Model
{
    protected $fillable = [
        'mata_kuliah_id',
        'kode_cpmk',
        'deskripsi',
        'bobot',
        'target',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function cpls(): BelongsToMany
    {
        return $this->belongsToMany(Cpl::class, 'cpmk_cpl')->withTimestamps();
    }
}
