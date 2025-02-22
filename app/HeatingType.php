<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HeatingType extends Model
{
   protected $table = 'heating_type';
protected $fillable = ['name'];
}
