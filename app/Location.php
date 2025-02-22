<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';
    protected $fillable = ['country_location','location', 'slug']; 
	
	 public $timestamps = false;
}
