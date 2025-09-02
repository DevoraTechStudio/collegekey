<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedPost extends Model
{
    use HasFactory;

    protected $table = 'saved_posts';

    protected $fillable = ['user_id', 'post_id','post_user_id'];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship with Post
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function postimages()
    {
        return $this->belongsTo(Postimages::class, 'post_id');
    }
    
}
