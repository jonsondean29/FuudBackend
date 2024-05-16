<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagsManagerModel extends Model
{

    protected $table = 'fuud_tags' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['parentid' ,'tag_name','added_by_super'];


    use HasFactory;
}
