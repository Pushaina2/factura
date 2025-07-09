<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// If you are not using Laravel Sanctum for API authentication,
// you should remove or comment out the following line:
// use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 * @package App\Models
 *
 * This model represents a user in the application.
 * It includes traits for factory support and notifications,
 * and defines mass assignable attributes, hidden attributes, and casts.
 */
class User extends Authenticatable
{
    // If you are not using Laravel Sanctum for API authentication,
    // ensure 'HasApiTokens' is removed from the 'use' statement below.
    // The line should look like this:
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',     // User's full name
        'email',    // User's email address (should be unique)
        'password', // User's hashed password
        'rol',      // User's role (e.g., admin, user, cashier)
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * These attributes will not be included when the model is converted to an array or JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * These attributes will be cast to native types when retrieved from the database.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime', // Casts 'email_verified_at' to a Carbon instance
        'password' => 'hashed',            // Automatically hashes the 'password' attribute when set
    ];

    // You can add relationships or custom methods here, for example:
    // public function isAdmin()
    // {
    //     return $this->rol === 'admin';
    // }
}