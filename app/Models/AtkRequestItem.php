<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtkRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'atk_request_id',
        'item_id',
        'qty_requested',
        'qty_approved_ketua',
        'qty_processed_operator',
    ];

    public function request()
    {
        return $this->belongsTo(AtkRequest::class, 'atk_request_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
