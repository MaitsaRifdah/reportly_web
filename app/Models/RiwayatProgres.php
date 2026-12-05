<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatProgres extends Model
{
    protected $table = 'riwayat_progres';

    protected $fillable = ['laporan_id', 'petugas_id', 'status_baru', 'catatan_progres', 'foto_penyelesaian'];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function fotoUrl(): ?string
    {
        return $this->foto_penyelesaian ? asset('storage/'.$this->foto_penyelesaian) : null;
    }
}
