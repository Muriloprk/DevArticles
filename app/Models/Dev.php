<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dev extends Model
{
    use HasFactory;

    /*ONE TO MANY COM USER*/
    public function user(){
        return $this->belongsTo('App\Models\User');
    }

    /*ONE TO MANY COM ARTICLES*/
    public function articles(){
        return $this->belongsToMany('App\Models\Article');
    }

    protected $guarded = [];
}
