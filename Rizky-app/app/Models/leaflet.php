<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class leaflet extends Model
{
    use HasFactory;

    protected $fillable = [
        'gambar',
        'leaflet',
        'jumlah',
    ];
}
