<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Support\Facades\Session;
$db_coon = Session::get('db_conn');
class Appointmentservice extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }
    protected $table = 'appointment_service'; // Specify the table name

    protected $fillable = ['service'];

    // Define relationship with users
    // public function users()
    // {
    //     return $this->hasMany(User::class, 'role');
    // }
}

