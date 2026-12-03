<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'bio',
        'avatar',
        'role',
        'skills',
        'experience_level',
        'receive_notifications',
        'country',
        'state',
        'city'
    ];
}
