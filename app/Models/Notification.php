<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'post_id', 'comment_id', 'type', 'notify_type', 'message', 'is_read'];

    // Notification.php
    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }


    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id'); // Assuming post_id is the foreign key
    }

    public function comment()
    {
        return $this->belongsTo(Comment::class, 'comment_id'); // Assuming comment_id is the foreign key
    }

}
