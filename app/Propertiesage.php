<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Propertiesage extends Model
{
    protected $table = 'propertyage';

     protected $fillable = ['id','code','name','status'];

     public $timestamps = false;
}
