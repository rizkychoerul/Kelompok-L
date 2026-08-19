<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class datacart extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_puskesmas',
        'jumlah_pesanan',
        'keterangan',
        'id_pesanan',
    ];

    // protected $table = [
    //     'datacarts'
    // ];

    protected $guarded = [
        'id'
    ];

    public function poster(): HasOne
    {
        return $this->hasOne(poster::class);
    }
}
