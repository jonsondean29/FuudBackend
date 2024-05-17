<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityPostModel extends Model
{

    protected $table = 'community' ;
    protected $primaryKey  = 'id' ;
    protected $fillable = ['creatorid', 'title' , 'description' , 'usertype' , 'totreply' , 'totview' ,'createdon'];

    use HasFactory;

    
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }


    public function replies()
    {
        return $this->hasMany(CommunityReplyModel::class);
    }


}
