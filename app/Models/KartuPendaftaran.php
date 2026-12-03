<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KartuPendaftaran extends Model
{
    protected $table = 'kartu_pendaftaran';

    protected $fillable = [
        'siswa_id',
        'status',
        'uid',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function berstatus(string $status): bool
    {
        return $this->status === $status;
    }

    public function kedaluwarsa(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}