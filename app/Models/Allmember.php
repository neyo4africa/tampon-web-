<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Allmember
 * @package App\Models
 * @version March 28, 2023, 8:58 am UTC
 *
 * @property integer $name
 * @property integer $gender
 * @property integer $dob
 * @property string $nationality
 * @property string $email
 * @property string $origin
 * @property string $marital
 * @property string $country
 * @property string $phone
 * @property boolean $tpofficial
 * @property string $post
 * @property string $lga
 * @property string $state
 * @property string $guild
 * @property string $nooffilms
 * @property string $films
 * @property string $address
 * @property string $filmlinks
 * @property string $photo
 * @property string $joinedyear
 * @property string $membershipno
 * @property string $theatreyear
 */
class Allmember extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'allmembers';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'name',
        'gender',
        'dob',
        'nationality',
        'email',
        'origin',
        'marital',
        'country',
        'phone',
        'official',
        'post',
        'lga',
        'state',
        'guild',
        'nooffilms',
        'films',
        'address',
        'filmlinks',
        'photo',
        'joinedyear',
        'membershipno',
        'theatreyear'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'gender' => 'string',
        'dob' => 'string',
        'nationality' => 'string',
        'email' => 'string',
        'origin' => 'string',
        'marital' => 'string',
        'country' => 'string',
        'phone' => 'string',
        'official' => 'string',
        'post' => 'string',
        'lga' => 'string',
        'state' => 'string',
        'guild' => 'string',
        'nooffilms' => 'string',
        'films' => 'string',
        'address' => 'string',
        'filmlinks' => 'string',
        'photo' => 'string',
        'joinedyear' => 'string',
        'membershipno' => 'string',
        'theatreyear' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'name' => 'required|string',
        'gender' => 'nullable|string',
        'dob' => 'nullable|string',
        'nationality' => 'nullable|string|max:255',
        'email' => 'nullable|string|max:255',
        'origin' => 'nullable|string',
        'marital' => 'nullable|string|max:255',
        'country' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:255',
        'official' => 'nullable|string',
        'post' => 'nullable|string',
        'lga' => 'nullable|string',
        'state' => 'nullable|string|max:255',
        'guild' => 'nullable|string|max:255',
        'nooffilms' => 'nullable|string',
        'films' => 'nullable|string',
        'address' => 'nullable|string',
        'filmlinks' => 'nullable|string',
        'photo' => 'nullable|string|max:255',
        'joinedyear' => 'nullable|string|max:255',
        'membershipno' => 'nullable|string|max:255',
        'theatreyear' => 'nullable|string|max:255',
        'deleted_at' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];
    
    public function guilds(){
        return $this->hasMany(Guild::class);
    }

    public function bots(){
        return $this->hasMany(Bot::class);
    }

    public function patrons(){
        return $this->hasMany(Patron::class);
    }

    
}
