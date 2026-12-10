<?php
namespace App\Models;

class User extends \Illuminate\Foundation\Auth\User {
    protected $fillable = ['name', 'email', 'password', 'role', 'api_token'];
    protected $hidden = ['password', 'api_token', 'remember_token'];
    protected $casts = ['password' => 'hashed'];
}
