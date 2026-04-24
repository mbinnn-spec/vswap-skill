<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    public $timestamps = false; // karena pakai waktu manual

    protected $fillable = [
        'sesi_id',
        'pengirim_id',
        'pesan',
        'waktu'
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiBarter::class, 'sesi_id');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }
}