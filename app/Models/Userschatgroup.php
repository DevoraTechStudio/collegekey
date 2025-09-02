<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Support\Facades\Session;
use App\Models\Post;
$db_coon = Session::get('db_conn');
class Userschatgroup extends Model
{
    use HasFactory;

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }
    protected $table = 'users_chat_group'; // Specify the table name

    protected $fillable = ['group_name','users','admins','created_by','image_url' ];

    // Define relationship with users
    // public function users()
    // {
    //     return $this->hasMany(User::class, 'role');
    // }

    // public function posts()
    // {
    //     return $this->hasMany(Post::class, 'clubbusiness_id', 'id');
    // }
}

