<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sub_community_data extends Model
{
    protected $table = 'sub_community_data';

    protected $fillable = ['id','community_id','name', 'status'];

 
	
	 public $timestamps = false;
    
}
