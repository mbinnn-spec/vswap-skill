<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiBarter extends Model
{
    protected $fillable = [
        'skill_id',
        'mentor_id',
        'mentee_id',
        'tanggal',
        'jam',
        'durasi',
        'catatan',
        'status'
    ];

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function mentee()
    {
        return $this->belongsTo(User::class, 'mentee_id');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'sesi_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'sesi_id');
    }
}
