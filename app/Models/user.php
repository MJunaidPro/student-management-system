<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
    'email',
    'password',
    'role',
    'class_id',
    'phone',
    'father_name',
    'joining_date',
    'address',
    'gender',
    'image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function studentClass()
{
    return $this->belongsTo(
        StudentClass::class,
        'class_id'
    );
}
}
