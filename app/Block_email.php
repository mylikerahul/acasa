<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Block_email extends Model{
    protected $table = 'block_email';
    protected $fillable = ['email','status'];	
	public $timestamps = false;
}