<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dinas extends Model
{
    protected $table = 'dinas';

    protected $guarded = ['id'];

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'dinas_id');
    }

    public function petugas()
    {
        return $this->hasMany(User::class, 'dinas_id');
    }
}