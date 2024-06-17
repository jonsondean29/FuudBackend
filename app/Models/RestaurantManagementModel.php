<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantManagementModel extends Model
{
    protected $table = "restaurants";
    protected $primaryKey = "id" ;
    protected $fillable = ['name','added_by','categoryid','categoryname ', 'tags' , 'tagsId' ,' shortdescription' ,'description' ,'location' ,'city'
    ,'state','docuntry','totfav' ,'totbeen' ,'tottry' ,'pincode' ,'phone' ,'lat' ,'lng' ,'fblink' ,'instalink' ,'rating' ,'totreviews' ,
    'barcode'  ,'slug' ,'isactive' ,'isexclusive' ,'isperks' ,'mainimg','createdon' ,'deleted' ,'use_third_party_check' ,'use_third_party_book_url',
    'address_1' ,'address_2' ,'updated_ip' ,'updated_by' ,'updated_by_name' ,'added_by_super' ,'price' ,'rating' ,'rating_link' ,'alternate_phone' ,
    'booking_url'
    ] ;

    
    use HasFactory;
}