<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['body','post_id','parent_id'];
    
    public function replies() {
        return $this->hasMany(Comment::class,'parent_id');
    }

    public function likes() {
        return $this->morphMany(Like::class,'likeable');
    }
}