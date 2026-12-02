<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Office extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
    ];

    
    public function members():BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'member_office')
                ->withTimestamps();
    }

    public function admins():BelongsToMany
    {
        return $this->belongsToMany(Administrator::class);
    }
}
