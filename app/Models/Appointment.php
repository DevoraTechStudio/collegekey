<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Support\Facades\Session;
$db_coon = Session::get('db_conn');
class Appointment extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }
    protected $table = 'appointment'; // Specify the table name

    protected $fillable = ['appointment_service_id', 'user_id', 'description', 'price', 'day', 'start_time', 'end_time', 'location', 'service_lenghth'];

    // Define relationship with users
     public function images()
     {
         return $this->hasMany(Appointmentimages::class, 'appointment_id');
     }
     public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

