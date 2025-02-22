<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Chatquestion extends Model{
    protected $table = 'chat_question';
    protected $fillable = ['id','question','status'];
    public $timestamps = false;
}
