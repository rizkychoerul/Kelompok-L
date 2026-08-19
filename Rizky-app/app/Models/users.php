<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class users extends Model
{
    use HasFactory, HasRoles, HasApiTokens;

    protected $primaryKey = [
        'id'
    ];

    protected $guarded = [
        'id'
    ];

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(loans::class);
    }
}
