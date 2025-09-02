<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Support\Facades\Session;
use App\Models\Post;
$db_coon = Session::get('db_conn');
class Clubbusines extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }
    protected $table = 'clubbusines'; // Specify the table name

    protected $fillable = ['type','name','cate' ];

    // Define relationship with users
    // public function users()
    // {
    //     return $this->hasMany(User::class, 'role');
    // }

    public function posts()
    {
        return $this->hasMany(Post::class, 'clubbusiness_id', 'id');
    }
}

