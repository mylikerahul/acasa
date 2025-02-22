<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Propertiescity extends Model
{
    protected $table = 'indiacities';

     protected $fillable = ['id','code','name','status'];

     public $timestamps = false;
}
