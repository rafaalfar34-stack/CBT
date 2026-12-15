<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = ['role_id', 'nama_lengkap', 'no_anggota', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'no_telepon', 'email'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
