<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryManagementModel extends Model
{

    protected $table = 'category' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['name' ,'parentid' ,'createdon' ,'updatedon'] ;
    use HasFactory;
}