<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment_plan extends Model
{
    protected $table = 'payment_plan';

     protected $fillable = ['id', 'name', 'percentage','status'];

     public $timestamps = false;
}
