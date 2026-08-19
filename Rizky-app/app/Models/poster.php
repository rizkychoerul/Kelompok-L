<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class poster extends Model
{
    use HasFactory;

    protected $fillable = [
        'gambar',
        'poster',
        'jumlah',
    ];

    public function datacart(): BelongsTo
    {
        return $this->belongsTo(datacart::class);
    }
}
