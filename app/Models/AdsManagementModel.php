<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdsManagementModel extends Model
{
    protected $table = 'restroads' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['restroid' ,'ad_view' ,'ad_type'  ,'adsposition' ,'ad_placement_selector' ,'ad_title' ,'ad_description' ,'target_url'   ,'is_disabled' , 'startedon' ,
     'endon'   ,'ad_image' ,'isactive' ,'createdon' ,'added_by'
    ] ;

    use HasFactory;
}
