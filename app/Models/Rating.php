<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sesi_id',
        'nilai',
        'komentar'
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiBarter::class, 'sesi_id');
    }
}