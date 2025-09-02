<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Support\Facades\Session;
$db_coon = Session::get('db_conn');
class Product extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }
    protected $table = 'product'; // Specify the table name

    protected $fillable = ['pro_cat_id', 'user_id', 'description'];

    // Define relationship with users
     public function images()
     {
         return $this->hasMany(Productimages::class, 'product_id');
     }

     public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

