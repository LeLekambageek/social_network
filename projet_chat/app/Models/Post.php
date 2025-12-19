<?php

namespace App\Models;

use App\Models\Like;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function author(){
        return $this->belongsTo(User::class);
    }

    protected $fillable = ['user_id', 'content'];

    public function likes(){
        return $this->hasMany(Like::class);
    }
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function createdAt(): Attribute
    {
         return new Attribute(
              get: fn ($value) => Carbon::parse($value)->diffForHumans(),
         );
    }
}
