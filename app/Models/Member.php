<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'state_id',
        'lga_id',
        'name',
        'gender',
        'status',
        'phone',
        'avatar',
        'kin',
        'blood_group',
        'address',
        'year_of_registration',
    ];
    
    
    public function country():BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function state():BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function lga():BelongsTo
    {
        return $this->belongsTo(Lga::class);
    }

    public function offices():BelongsToMany
    {
        return $this->belongsToMany(Office::class, 'member_office')
        ->withTimestamps();
    }
    
    public function admins():BelongsToMany
    {
        return $this->belongsToMany(Administrator::class);
    }
    
     public function guilds():BelongsToMany
    {
        return $this->belongsToMany(Guild::class);
    }

    public function films():HasMany
    {
        return $this->hasMany(Film::class);
    }
}
