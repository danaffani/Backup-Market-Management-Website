<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class LocalAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'local_admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'id_kota'
    ];

   
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'id_kota');
    }

    public function createdPemilik()
    {
        return $this->morphMany(Pemilik::class, 'created_by');
    }

    public function editedPemilik()
    {
        return $this->morphMany(Pemilik::class, 'edited_by');
    }

}

