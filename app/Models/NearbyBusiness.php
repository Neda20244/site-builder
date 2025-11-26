<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NearbyBusiness extends Model
{
     protected $fillable = [
        'name',
        'category',
        'address',
        'phone',
        'postal_code',
        'job_id',
        'email',
        'website'
    ];
}
