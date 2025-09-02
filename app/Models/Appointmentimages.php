<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Support\Facades\Session;
$db_coon = Session::get('db_conn');
class Appointmentimages extends Model
{
    use HasFactory;

    // protected $connection = 'u156753521_roxar'; // Specify the database connection

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }
    protected $table = 'appointment_images'; // Specify the table name

    protected $fillable = ['appointment_id', 'images', 'cloud_flare_url' ,'thumbnail'];

    // Define relationship with users
    // public function users()
    // {
    //     return $this->hasMany(User::class, 'role');
    // }

    protected $appends = ['full_image_path'];

    public function getFullImagePathAttribute()
    {
        if (isset($this->attributes['images'])) {
            return asset('media/post_image/' . $this->attributes['images']);
        }

        return null;
    }
    // Postimages.php
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

}

