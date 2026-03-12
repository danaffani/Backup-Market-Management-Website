<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    use HasFactory;

    protected $table = 'pemilik';

    protected $fillable = [
        'nama',
        'alamat',
        'kota',
        'nik',
        'no_wa',
        'no_telp',
        'created_by',   
        'edited_by',
        'created_by_superadmin',
        'edited_by_superadmin',
    ];

    // public function createdBy()
    // {
    //     return $this->belongsTo(User::class, 'created_by');
    // }

    // public function editedBy()
    // {
    //     return $this->belongsTo(User::class, 'edited_by');
    // }

    public function createdBy()
    {
        return $this->morphTo();
    }

    public function editedBy()
    {
        return $this->morphTo();
    }
    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota');
    }

}
