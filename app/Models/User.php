<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
protected $fillable = [
'name', 'email', 'password', 'phone', 'role'
];


protected $hidden = ['password'];


public function getJWTIdentifier()
{
return $this->getKey();
}


public function getJWTCustomClaims()
{
return [];
}


public function kos()
{
return $this->hasMany(Kos::class);
}


public function books()
{
return $this->hasMany(Book::class);
}
}