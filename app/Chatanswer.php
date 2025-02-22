<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Chatanswer extends Model{
    protected $table = 'chat_answer';
    protected $fillable = ['q_id','answer','status'];
    public $timestamps = false;
}
