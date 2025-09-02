<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Add this import
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;

class User extends Authenticatable  // Extend Authenticatable instead of Model
{
    use HasFactory;

    protected $connection;

    protected function setConnectionFromSession()
    {
        $this->connection = Session::get('db_conn');
    }

    protected $table = 'users';

    protected $fillable = [
        'user_name',
        'email',
        'role',
        'businessurl',
        'cluburl',
        'clubtype',
        'businesstype',
        'bio',
        'image',
        'is_deleted',
        'password',
        'verifytoken',
        'fcm_token',
        'status',
        'university_name',
        'cloud_flare_url'
    ];

    // Define relationship with roles
    public function roles()
    {
        return $this->hasMany(Role::class, 'id', 'role');
    }

    protected $appends = ['full_image_path', 'club_or_business_name'];

    public function getFullImagePathAttribute()
    {
        if (isset($this->attributes['image'])) {
            return asset('media/profile_image/' . $this->attributes['image']);
        }

        return null;
    }

    public function getClubOrBusinessNameAttribute()
    {
        $clubName = Clubbusines::where('id', $this->clubtype)->value('name');
        $businessName = Clubbusines::where('id', $this->businesstype)->value('name');

        return $clubName ?? $businessName ?? null;
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id');
    }
    // app/Models/User.php

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    // Optional: Scope for active users
    // public function scopeActive($query)
    // {
    //     return $query->where('is_deleted', 0);
    // }
    // // In User model
    // protected static function booted()
    // {
    //     static::addGlobalScope('notDeleted', function ($query) {
    //         $query->where('is_deleted', 0);
    //     });
    // }
    public function clubType()
    {
        return $this->belongsTo(Clubbusines::class, 'clubtype');
    }
    
    public function businessType()
    {
        return $this->belongsTo(Clubbusines::class, 'businesstype');
    }
    
}
