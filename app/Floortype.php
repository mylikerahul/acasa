<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Floortype extends Model
{
    protected $table = 'floor_type';


    protected $fillable = ['name'];
}
