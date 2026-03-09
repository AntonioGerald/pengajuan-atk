<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'ketua_id',
    ];

    public function ketua()
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function atkRequests()
    {
        return $this->hasMany(AtkRequest::class);
    }
}
