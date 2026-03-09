<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'satuan',
        'stok',
        'aktif',
        'image_path',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function requestItems()
    {
        return $this->hasMany(AtkRequestItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(ItemStockMovement::class);
    }
}
