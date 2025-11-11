<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name','email','password',
        'phone','address','birthday','age','github',
        'course','objective','skills','education',
        'achievements','projects','certifications','hobbies','photo',
    ];

    protected $hidden = [
        'password','remember_token',
    ];

    public function educations()
    {
        return $this->hasMany(Education::class)->orderBy('id', 'asc');
    }
}