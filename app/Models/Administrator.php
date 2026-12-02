<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Administrator extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function members():BelongsToMany
    {
        return $this->belongsToMany(Member::class);
    }

    public function offices():BelongsToMany
    {
        return $this->belongsToMany(Office::class);
    }
}
