<?php



namespace App;



use Illuminate\Database\Eloquent\Model;



class Country extends Model

{

    protected $table = 'country';



    protected $fillable = ['id','code','name','status'];



 

	

	 public $timestamps = false;

    

}

