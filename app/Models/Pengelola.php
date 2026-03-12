<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengelola extends Model
{
    use HasFactory;

    protected $table = 'pengelola';

    protected $fillable = [
        'id_admin',
        'id_pasar',
        'created_by',
        'edited_by',
    ];

    public function admin()
    {
        return $this->belongsTo(LocalAdmin::class, 'id_admin');
    }

    public function pasar()
    {
        return $this->belongsTo(Pasar::class, 'id_pasar');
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