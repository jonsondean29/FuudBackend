<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountriesModel extends Model
{
    protected $table = 'countries' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['country_name' ,'added_by' ,'short_name' ,'flagimg'] ;

    use HasFactory;
}
