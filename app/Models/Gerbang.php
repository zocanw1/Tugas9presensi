<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gerbang extends Model
{
    protected $table = 'gerbang';

    protected $fillable = [
        'nama',
        'kode',
        'lokasi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class);
    }
}
