<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtkRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_id',
        'team_id',
        'catatan',
        'status',
        'ketua_id',
        'operator_id',
        'ketua_note',
        'operator_note',
        'ketua_decided_at',
        'operator_decided_at',
        'completed_at',
    ];

    protected $casts = [
        'ketua_decided_at' => 'datetime',
        'operator_decided_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function ketua()
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function items()
    {
        return $this->hasMany(AtkRequestItem::class);
    }
}
