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

    protected $fillable = ['caption','user_id','post_type','url'];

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



  

  

 
}

