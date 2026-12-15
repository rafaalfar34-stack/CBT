<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = ['role_id', 'nama_kegiatan', 'kategori', 'deskripsi', 'tanggal_kegiatan', 'tempat', 'kuota'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function anggota()
    {
        return $this->belongsToMany(Anggota::class, 'absensi', 'kegiatan_id', 'anggota_id')
            ->withPivot('status');
    }
}
