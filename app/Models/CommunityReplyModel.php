<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityReplyModel extends Model
{

    protected $table = 'communityreply' ;
    protected $primaryKey  = 'id' ;
    protected $fillable = [ 'communityid' , 'userid' ,'description' , 'usertype' , 'parentid'  ,'lastreply' ,'is_admin_reply' ,'createdon' ]; 
    use HasFactory;
}
