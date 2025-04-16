<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
$db_coon = Session::get('db_conn');
class Hideaccount extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    { 
        $this->connection = Session::get('db_conn');
    } 
    protected $table = 'hideaccount'; // Specify the table name

    protected $fillable = ['account_id','user_id'];
    public function user()
    {
        return $this->belongsTo(User::class, 'account_id', 'id');
    }
    

 
}

