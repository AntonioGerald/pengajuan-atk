<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtkItem extends Model
{
    use HasFactory;

    protected $table = 'items';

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
}
