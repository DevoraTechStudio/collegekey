<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'post_id', 'comment','receiver_id','parent_comment_id','image'];

    // Relationship with User
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_comment_id')->with(['sender', 'receiver', 'replies']);
    }


    // Relationship with Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // 'user_id' should be the foreign key in posts table
    }
    

}

