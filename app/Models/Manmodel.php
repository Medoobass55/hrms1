<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manmodel extends Model
{
    use HasFactory;
    protected $table="man";
    public $timestamps = false;
    protected $fillable=[
        'name', 'addrees','salrey'
    ];


    
   
}