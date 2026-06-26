<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Lumen\Auth\Authorizable;

use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Model implements AuthenticatableContract, AuthorizableContract, JWTSubject
{
    use Authenticatable, Authorizable, HasFactory;

    // Kalau primary key di DB namanya 'ID' bukan 'id'
    protected $primaryKey = 'ID';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'USERNAME', 'PASSWORD', 'ROLE',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var string[]
     */
    protected $hidden = [
        'PASSWORD',
    ];

    // Implement method getJWTIdentifier() dari JWTSubject
    public function getJWTIdentifier()
    {
        return $this->getKey();  // ini bakal return 'ID' user
    }

    // Implement method getJWTCustomClaims() dari JWTSubject
    public function getJWTCustomClaims()
    {
        return [];
    }
}