<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiwaliPlan extends Model
{
    protected $table = 'diwali_plans';

    protected $fillable = ['house_name', 'puja_on', 'lamp_count', 'guests', 'rangoli', 'sweets', 'note'];

    protected $casts = ['puja_on' => 'datetime', 'rangoli' => 'boolean'];
}
