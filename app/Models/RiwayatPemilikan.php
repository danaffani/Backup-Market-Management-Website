<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPemilikan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pemilikan';

    protected $fillable = [
        'id_tenant',
        'tgl_transaksi',
        'id_pemilik_lama',
        'id_pemilik_baru',
        'created_by',
        'edited_by',
        'created_by_superadmin',
        'edited_by_superadmin',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
    }

    public function pemilikLama()
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik_lama');
    }

    public function pemilikBaru()
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik_baru');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editedBy()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}