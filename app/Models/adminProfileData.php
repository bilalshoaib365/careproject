<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class adminProfileData extends Model
{
    protected $fillable = [
        'admin_id', 'full_name', 'email', 'number'
    ];
}
