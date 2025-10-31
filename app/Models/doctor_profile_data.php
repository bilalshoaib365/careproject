<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class doctor_profile_data extends Model
{
    protected $fillable = [
        'doctor_id', 'user_name', 'email', 'number'
    ];
}
