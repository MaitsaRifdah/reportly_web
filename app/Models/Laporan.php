<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'kode_tiket',
        'user_id',
        'kategori_id',
        'dinas_id',
        'judul',
        'deskripsi',
        'alamat_lokasi',
        'latitude',
        'longitude',
        'foto_bukti',
        'status',
        'catatan_admin',
    ];

    public const LABEL_STATUS = [
        'menunggu' => 'Menunggu Verifikasi',
        'diverifikasi' => 'Diverifikasi',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public const ALUR = [
        'menunggu',
        'diverifikasi',
        'diproses',
        'selesai',
    ];

    public const LABEL_PRIORITAS = [
        'rendah' => 'Rendah',
        'sedang' => 'Sedang',
        'tinggi' => 'Tinggi',
    ];

    public function labelPrioritas(): string
    {
        return self::LABEL_PRIORITAS[$this->prioritas] ?? ucfirst((string) $this->prioritas);
    }

    public static function buatKodeTiket(): string
    {
        return 'RPT-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
    }

    public function labelStatus(): string
    {
        return self::LABEL_STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function fotoUrl(): string
    {
        if (! $this->foto_bukti) {
            return asset('images/placeholder.png');
        }

        if (str_starts_with($this->foto_bukti, 'http')) {
            return $this->foto_bukti;
        }

        return asset('storage/' . $this->foto_bukti);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriFasilitas::class, 'kategori_id');
    }

    public function dinas()
    {
        return $this->belongsTo(Dinas::class, 'dinas_id');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatProgres::class, 'laporan_id')->latest();
    }

    public function dukungans()
    {
        return $this->hasMany(DukunganLaporan::class, 'laporan_id');
    }

    public function komentars()
    {
        return $this->hasMany(KomentarLaporan::class, 'laporan_id')->latest();
    }

    public function didukungOleh(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->dukungans()->where('user_id', $user->id)->exists();
    }
}