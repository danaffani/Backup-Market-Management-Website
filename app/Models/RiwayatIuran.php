<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatIuran extends Model
{
    use HasFactory;

    protected $table = 'riwayat_iuran';

    protected $fillable = [
        'id_tenant',
        'tahun_bulan',
        'jml_bayar',
        'tgl_bayar',
        'created_by',
        'edited_by',
        'created_by_superadmin',
        'edited_by_superadmin',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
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