<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'produced_by',
        'year_produced',
        'url',
        'cover',
    ];

    public function users():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

   
}
