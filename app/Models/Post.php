<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
$db_coon = Session::get('db_conn');
class Post extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    } 

    protected $table = 'post'; // Specify the table name

    protected $fillable = ['caption','user_id','post_type','url','clubbusiness_id','user_type'];

    // Define relationship with users
    public function postimages()
    {
        return $this->hasMany(Postimages::class, 'post_id');
    }
  

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
  // Append custom attributes to the JSON representation of the model

  // Relationship for saved posts
  public function savedByUsers()
  {
      return $this->hasMany(SavedPost::class, 'post_id');

  }
// Post.php

       /**
     * Get all top-level comments for the post with relationships
     */
    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id')
            ->whereNull('parent_comment_id')
            ->with(['sender', 'receiver', 'replies']);
    }

    /**
     * Get formatted comment data for the post
     * @return array Formatted comment data
     */
    public function comment_data(): array
    {
        // Get the first 2 top-level comments with their relationships
        $comments = $this->comments()->limit(2)->get();

        $commentData = [];
        foreach ($comments as $comment) {
            $commentData[] = [
                'id' => $comment->id,
                'sender_id' => $comment->sender_id,
                'sender_name' => $comment->sender->name,
                'receiver_id' => $comment->receiver_id,
                'receiver_name' => $comment->receiver ? $comment->receiver->name : null,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at,
                'replies' => $this->formatReplies($comment->replies),
            ];
        }
        return $commentData;
    }

    /**
     * Helper function to format replies recursively
     * @param \Illuminate\Database\Eloquent\Collection $replies
     * @return array Formatted replies
     */
    private function formatReplies($replies): array
    {
        $replyData = [];
        foreach ($replies as $reply) {
            $replyData[] = [
                'id' => $reply->id,
                'sender_id' => $reply->sender_id,
                'sender_name' => $reply->sender->name,
                'receiver_id' => $reply->receiver_id,
                'receiver_name' => $reply->receiver ? $reply->receiver->name : null,
                'comment' => $reply->comment,
                'created_at' => $reply->created_at,
                'replies' => $this->formatReplies($reply->replies), // Recursive call
            ];
        }
        return $replyData;
    }

 
}

