<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kota;

class Pasar extends Model
{
    use HasFactory;

    protected $table = 'pasar';

    protected $fillable = [
        'nama',
        'alamat',
        'kota',
        'latitude',
        'longitude',
        'kode_pasar',
        'created_by',
        'edited_by',
    ];

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota');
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