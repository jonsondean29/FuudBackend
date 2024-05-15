<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdsManagementModel extends Model
{
    protected $table = 'smart_ads' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['ad_view' ,'ad_type'  ,'ad_placement' ,'ad_placement_selector' ,'ad_title' ,'ad_description' ,'target_url' ,'added_by' ,'is_disabled' ,
        'ad_image'
    ] ;

    use HasFactory;
}
