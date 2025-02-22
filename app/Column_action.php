<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Column_action extends Model
{
    protected $table = 'column_action';
     protected $fillable = ['module_name', 'lable', 'status'];
     public $timestamps = false;
}
