<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    /*ONE TO MANY COM USER*/
    public function user(){
        return $this->belongsTo('App\Models\User');
    }

    /*MANY TO MANY COM DEVS*/
    public function devs(){
        return $this->belongsToMany('App\Models\Dev');
    }

    protected $guarded = [];

    public function setSlugAttribute($value){
        $this->attributes['slug'] = Str::snake(strtolower($value));
    }
}
