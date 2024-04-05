<?php

namespace App\Http\Controllers;

use App\Models\RestaurantManagementModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestaurantManagement extends Controller
{
    public function addCustomerRestaurant(){
        return view('add_restaurant') ;
    }

    public function fetchRestaurantCategory(){
        $sData = DB::table('category')->get() ;

        return $sData ;
    }

    //! register the restaurant data
    public function registerRestaurantData(Request $req){
     

        //! get category name by id  
        $sCategoryId = $req->categoryname ;
        $sCategoryName = DB::table('category')->where('id', $sCategoryId)->select('name')->get();
        $sCategoryName = $sCategoryName[0]->name ;

    
        
        //! insert the restaurant data 
        $sRest = new RestaurantManagementModel() ;
        $sRest->name = $req->name ;
        $sRest->added_by = session('customer_id');
        $sRest->phone = $req->phone ;
        $sRest->categoryid = $sCategoryId ;
        $sRest->categoryname = $sCategoryName ;
        $sRest->tags = $req->tags ;
        $sRest->shortdescription = $req->shortdescription ;
        $sRest->description = $req->description ;
        $sRest->location = $req->location ;
        $sRest->city = $req->city ;
        $sRest->state = $req->state ;
        $sRest->docuntry = $req->docuntry ;
        $sRest->pincode = $req->pincode ;
        $sRest->lat = $req->lat ;
        $sRest->lng = $req->lng ;

        //! check empty 
        $sRest->fblink = $req->fblink  ? $req->fblink : "N/A" ;
        $sRest->instalink = $req->instalink ? $req->instalink : "N/A" ;
        $sRest->barcode = $req->barcode  ? $req->barcode :"N/A" ;
        $sRest->rating = $req->rating ? $req->rating : 0.00 ;
        $sRest->totreviews = $req->totreviews ?  $req->totreviews : 0 ;

        $sRest->slug = $req->slug ? $req->slug : "N/A" ;
        $sRest->isactive =  $req->isactive   ? $req->isactive  :  1;
        $sRest->isexclusive = $req->isexclusive ? $req->isexclusive : 1;
        $sRest->isperks = 1 ;

        $sRest->createdon = date('Y-m-d H:i:s');
        $sRest->updatedon = date('Y-m-d H:i:s');
        
        if ($req->file('mainimg')) {
            $imageName = time()."_".$req->file('mainimg')->getClientOriginalName() ;
            
            $sUploaded = $req->mainimg->move(public_path('restaurantImages'), $imageName);
            
            if( $sUploaded){
                $sRest->mainimg = $imageName;
            }
            
        }
        
        //! save the form data
        $sResult = $sRest->save() ;

        if($sResult){
            return redirect()->back()->with('success','Restaurant Added SuccessFully') ;
        }else{
            return redirect()->back()->with('error','Error !! Please Try After Some Time') ;
        }
    }

    public function viewRestaurantList(){
        return view('view_restaurant_list') ;
    }

    public function fetchRestaurantList(){

        $sRest = RestaurantManagementModel::where('added_by', session('customer_id'))->get();

        return  $sRest ;

    }
}