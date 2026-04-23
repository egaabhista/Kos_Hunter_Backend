<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Review extends Model
{
protected $fillable = ['kos_id', 'user_id', 'comment','rating'];


public function user()
{
return $this->belongsTo(User::class);
}


public function kos()
{
return $this->belongsTo(Kos::class);
}

public function replies()
{
    return $this->hasMany(Review::class, 'parent_id');
}

public function parent()
{
    return $this->belongsTo(Review::class, 'parent_id');
}

}