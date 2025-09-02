<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'receiver_id','group_id', 'message','image','cloud_flare_url','is_read','add_money','note'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }


    protected $appends = ['full_image_path'];

    public function getFullImagePathAttribute()
    {
        if (isset($this->attributes['image'])) {
            return asset('media/message_image/' . $this->attributes['image']);
        }
  
        return null;
    }
}

