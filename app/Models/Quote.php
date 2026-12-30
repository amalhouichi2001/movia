<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
   protected $fillable = [
    'name',
    'phone',
    'email',
    'from_city',
    'to_city',
    'move_date',
    'housing_type',
    'description',
    'status', // ✅
];


}
