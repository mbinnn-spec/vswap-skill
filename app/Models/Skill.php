<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'nama_skill',
        'kategori',
        'deskripsi',
        'status_skill',
        'user_id'
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relasi ke sesi barter
    public function sesiBarters()
    {
        return $this->hasMany(SesiBarter::class);
    }
}