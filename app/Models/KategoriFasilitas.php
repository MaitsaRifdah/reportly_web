<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class KategoriFasilitas extends Model
{
    protected $table = 'kategori_fasilitas';

    protected $guarded = ['id'];

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'kategori_id');
    }

    public function dinas()
    {
        $fk = Schema::hasColumn($this->getTable(), 'dinas_default_id')
            ? 'dinas_default_id'
            : 'dinas_id';

        return $this->belongsTo(Dinas::class, $fk);
    }
}