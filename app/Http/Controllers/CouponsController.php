<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\CountriesModel;
use App\Models\CouponsModel;
use App\Models\RestaurantManagementModel;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\Financial\Coupons;

class CouponsController extends Controller
{
    protected $sCouponMapping = 'couponforrestaurant' ;

    public function openCouponAddPage(){

        return view('add_coupon') ;
    }

    public function registerCouponsRestaurantData(Request $req){

        try{

            // $req->noofusage = empty($req->noofusage) ? 0 : $req->noofusage;


            $sValidatedData = $req->validate([
                'code' => 'required|string|max:255',
                'details' => 'nullable',
                'restroid' => 'nullable',
                'startdate' => 'required|date',
                'enddate' => 'required|date',
                'discount'  => 'required|integer' ,
                'noofusage' =>  'nullable' ,
                'discounttype'  => 'required|string' ,
                'markAllRestaurants' => 'nullable' ,
                'type'  => 'nullable' ,
                'country'  => 'nullable' ,
                'markAllCountry' => 'nullable' ,

            ]);
  

            if($sValidatedData['noofusage'] == '' || empty($sValidatedData['noofusage']) ){
                $sValidatedData['noofusage'] =  0 ;
            }
            
            $sGetallRestroid = [] ;
            $sGetallCountryId = [] ;


            if(isset($sValidatedData['restroid'])){
                $sGetallRestroid =  $sValidatedData['restroid'] ;
            }

            
            if(isset($sValidatedData['country'])){
                $sGetallCountryId =  $sValidatedData['country'] ;
            }


            if($sValidatedData['noofusage'] == 0){
                $sValidatedData['type'] =  'unlimited' ;
            }

            if(isset($sValidatedData['markAllRestaurants']) && $sValidatedData['markAllRestaurants'] === 'on' ){
                $sValidatedData['all_restro_selected'] =  '1' ;
            }



            $sValidatedData['restroid'] =  0 ;
            $sValidatedData['country'] =  0 ;

            $sValidatedData['created_by'] = session('customer_id') ;
            $sValidatedData['createdon'] = date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['startdate'] =  date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['enddate'] = date('Y-m-d' , strtotime($sValidatedData['enddate'])) ;

            $sResult = CouponsModel::create($sValidatedData)   ;

            if($sResult){


                //! sotre and handlie for restro and country here
                if (isset($sValidatedData['markAllCountry']) && $sValidatedData['markAllCountry'] === 'on') {
                    // Handle marking all countries
                    $countries = CountriesModel::all();
                
                    foreach ($countries as $country) {
                        DB::table('coupons_country')->insert([
                            'countryId' => $country->id,
                            'couponId' => $sResult->id,
                        ]);
                    }
                
                    if (!isset($sValidatedData['markAllRestaurants']) || $sValidatedData['markAllRestaurants'] !== 'on') {
                        // Handle specific restaurants if 'markAllRestaurants' is not on
                        foreach ($sGetallRestroid as $restId) {
                            DB::table($this->sCouponMapping)->insert([
                                'restaurantid' => (int)$restId,
                                'couponId' => $sResult->id,
                            ]);
                        }
                    } else {
                        // Handle all restaurants for all countries
                        $countries = DB::table('coupons_country')->select('countryId')->get();
                
                        foreach ($countries as $country) {
                            $countryData = CountriesModel::find($country->countryId);
                            $restaurants = RestaurantManagementModel::whereRaw('LOWER(docuntry) = ?', [strtolower($countryData->short_name)])->pluck('id')->toArray();
                
                            foreach ($restaurants as $restId) {
                                DB::table($this->sCouponMapping)->insert([
                                    'restaurantid' => (int)$restId,
                                    'couponId' => $sResult->id,
                                ]);
                            }
                        }
                    }
                } else {
                    // Handle specific countries
                    foreach ($sGetallCountryId as $countryId) {
                        DB::table('coupons_country')->insert([
                            'countryId' => (int)$countryId,
                            'couponId' => $sResult->id,
                        ]);
                    }
                
                    if (isset($sValidatedData['markAllRestaurants']) && $sValidatedData['markAllRestaurants'] === 'on') {
                        // Handle all restaurants for a specific country
                        $countryId = (int)$sValidatedData['country'];
                        $countryData = DB::table('countries')->where('id', $countryId)->first();
                        $restaurants = RestaurantManagementModel::whereRaw('LOWER(docuntry) = ?', [strtolower($countryData->short_name)])->pluck('id')->toArray();
                
                        foreach ($restaurants as $restId) {
                            DB::table($this->sCouponMapping)->insert([
                                'restaurantid' => (int)$restId,
                                'couponId' => $sResult->id,
                            ]);
                        }
                    } else {
                        // Handle specific restaurants for a specific country
                        foreach ($sGetallRestroid as $restId) {
                            DB::table($this->sCouponMapping)->insert([
                                'restaurantid' => (int)$restId,
                                'couponId' => $sResult->id,
                            ]);
                        }
                    }
                }
                



                session(['msg' => config('workflow.S1')]) ;
                return redirect()->back() ;
            }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
            }

        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }

    }


    //! view coupons
    public function viewAllCouponsList(){
        try{

            return view('view_all_coupons') ;

        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
    }

    //! fetch coupons
    public function fetchAllCouponsList(Request $req){
        try{

            $sCountryName =  isset($req->countryName) ? $req->countryName :  0 ;
            $sGetCountry = CountriesModel::whereRaw('LOWER(short_name) = ?' , [strtolower($sCountryName)])->select('id')->first() ;
            // dd($sCountryName);

                $sFetchCoupons = DB::table('coupons')
                            ->leftJoin('couponsuses', 'coupons.id', '=', 'couponsuses.couponid')
                            ->leftJoin('fuud_registered_users as  user_details', 'user_details.reg_user_id', '=', 'couponsuses.userid')
                            ->select('coupons.*', DB::raw('COUNT(couponsuses.couponid) as coupon_uses'))
                            ->groupBy('coupons.id', 'coupons.country' ,'coupons.details', 'coupons.code' ,'coupons.startdate' , 'coupons.enddate' ,'coupons.type' ,'coupons.restroid' ,
                            'coupons.all_restro_selected' , 'coupons.minorderamt' , 'coupons.maxdiscountamt' ,'coupons.discount' ,'coupons.discounttype'  ,
                            'coupons.createdon' ,  'coupons.isactive'  ,'coupons.noofusage' , 'coupons.created_by'  , 'coupons.updatedon' , 'coupons.created_at' ,'coupons.updated_at'
                            ) 
                            ->orderBy('coupons.id', 'desc') ;

                        if($sCountryName != 0 ){
                            $sFetchCoupons->where('coupons.country' ,  (int)$sGetCountry->id);
                        }
                        
                    $sResult =    $sFetchCoupons->get();
                        

                        foreach ($sResult as $coupon) {
                            
                            $sCouponId = (int)$coupon->id;
                            $sCouponsRest = DB::table('couponforrestaurant as coupon')
                                            ->leftJoin('restaurants as rest' , 'rest.id','=' , 'coupon.restaurantid')
                                            ->select('rest.name' ,'coupon.restaurantid','coupon.couponId')
                                            ->where('coupon.couponId' , $sCouponId )
                                            ->get() ;
                            $coupon->restaurants = $sCouponsRest ;
                        
                        }



            // dd($sFetchCoupons) ;

            if($sResult){
                return response()->json(['status' => true , 'data'=> $sResult ]) ;
            }else{
                return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
            }


        }catch(Exception $e){
                echo $e->getmessage();die;
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg'=> config('workflow.E2') ]) ;
          }

    }

    public function removeCouponForRestaurant(Request $req){
        try{

            $sId = $req->id ;

            $sResult = CouponsModel::where('id' , $sId )->delete() ;

            if($sResult){
                $sCoupon  = DB::table("{$this->sCouponMapping}")
                            ->where('couponId' , $sId)->delete() ;

                if($sCoupon){
                    return response()->json(['status' => true , 'is_deleted'=> true ]) ;
                }else{
                    return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
                }
            }



        }catch(Exception $e){
            
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg'=> config('workflow.E2') ]) ;
          }

    }


    public function updateSingleCouponData(Request $req){
        try{
            $sId = $req->couponId ;

            if(!$sId){
                return redirect()->route('customer.admin_panel');
            }

            $sCoupon = CouponsModel::find($sId);

            if ($sCoupon) {
                $sGetAllRestIds = DB::table($this->sCouponMapping)
                                    ->where('couponId', $sId)
                                    ->pluck('restaurantid')
                                    ->toArray();
            
                $sRestDetails = RestaurantManagementModel::whereIn('id', $sGetAllRestIds)
                                                         ->select('name', 'id')
                                                         ->get()
                                                         ->toArray();

                $sFinalArray = [
                    'coupon' => $sCoupon,
                    'restaurants' => $sRestDetails
                ];

  

            if($sCoupon){
                return view('update_coupon_data' , ['data' => $sFinalArray]) ;
            }
            
        }
        }catch(Exception $e){
            echo $e->getMessage();die;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
    }

    //! modify coupon data
    public function modifySingleCouponData(Request $req){
        try{

            $sId =  $req->couponId ;
            $sValidatedData = $req->validate([
                'code' => 'required|string|max:255',
                'details' => 'nullable',
                'restroid' => 'nullable',
                'startdate' => 'required|date',
                'enddate' => 'required|date',
                'discount'  => 'required' ,
                'noofusage' =>  'nullable' ,
                'discounttype'  => 'required|string' ,
                // 'markAllRestaurants' => 'nullable' ,
                'type'  => 'nullable' ,
                'country'  => 'required|integer'
               
            ]);
            
            $sGetallRestroid = [] ;

            // dd($sValidatedData['markAllRestaurants']) ;
            $sMarkAllRestaurants = $req->markAllRestaurants ;
            // dd($sMarkAllRestaurants);

            
            
            if($sValidatedData['noofusage'] == '' || empty($sValidatedData['noofusage']) ){
                $sValidatedData['noofusage'] =  0 ;
            }

            if(isset($sValidatedData['restroid'])){
                $sGetallRestroid =  $sValidatedData['restroid'] ;
            }
            // dd($sGetallRestroid) ;

            

            if($sValidatedData['noofusage'] == 0){
                $sValidatedData['type'] =  'unlimited' ;
            }

            if(isset($sMarkAllRestaurants) && $sMarkAllRestaurants  === 'on' ){
                $sValidatedData['all_restro_selected'] =  '1' ;
            }else{
                $sValidatedData['all_restro_selected'] =  '0' ;
            }


            $sValidatedData['restroid'] =  0 ;

            $sValidatedData['created_by'] = session('customer_id') ;
            $sValidatedData['createdon'] = date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['startdate'] =  date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['enddate'] = date('Y-m-d' , strtotime($sValidatedData['enddate'])) ;
          
            $sResult = CouponsModel::where('id' , $sId )->update($sValidatedData)   ;

            if($sResult){

                $sDeleteOldMapping =  DB::table($this->sCouponMapping)->where('couponId' , $sId )->delete();
                
                if(isset($sMarkAllRestaurants) && $sMarkAllRestaurants  === 'on' ){

                             //! get restaurant on country
                             $cID = (int)$sValidatedData['country'] ;
                             $sCountry =  DB::table('countries')->where('id' , $cID)->first() ;
                             $cName = $sCountry->country_name ;

                             $sGeAllRest  = RestaurantManagementModel::whereRaw('LOWER(docuntry) = ?', [strtolower($cName)])->pluck('id')->toArray();

                    // $sGeAllRest  = RestaurantManagementModel::pluck('id')->toArray();

                    foreach ($sGeAllRest as $key => $value) {
                            $sAdd = DB::table("{$this->sCouponMapping}")
                                    ->insert([
                                        'restaurantid' => (int)$value ,
                                        'couponId'  =>   $sId,
                                    ]);
                    }
                    

                }else{
                    foreach ($sGetallRestroid as $key => $value) {
                        $sAdd = DB::table($this->sCouponMapping)
                                ->insert([
                                    'restaurantid' => (int)$value , 
                                    'couponId'  =>   $sId ,
                                ]);
                    }
                }

                session(['msg' => config('workflow.S1')]) ;
                return redirect()->back() ;
            }else{
                session(['msg' => config('workflow.E1')]) ;
            }
            
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }

    }


    //! get restaurants from the ids
    public function fetchMappedRestuarants(Request $req){

        try{


            $sRestID = (int)$req->id;

            // dd($sRestID) ;

            // $usageCounts = DB::table('couponsuses')
            //     ->select('rc.couponId', 'rc.restaurantid', DB::raw('COUNT(couponsuses.id) as usage_count'))
            //     ->leftJoin("{$this->sCouponMapping} as rc", 'couponsuses.restroid', '=', 'rc.restaurantid')
            //     ->groupBy('rc.couponId', 'rc.restaurantid');

            // Main query
            $sGetAllCoupons = CouponsModel::leftJoin("{$this->sCouponMapping} as rc", 'rc.couponId', '=', 'coupons.id')
                            // ->leftJoin('couponsuses as cuses', 'cuses.restroid', '=', 'rc.restaurantid')
                            ->where('rc.restaurantid', $sRestID)
                            ->whereDate('coupons.startdate', '<=', Carbon::now())
                            ->whereDate('coupons.enddate', '>=', Carbon::now())
                            // ->where('coupons.noofusage', '>', 0)
                            ->select(
                                'rc.restaurantid',
                                'coupons.id',
                                'coupons.type',
                                'coupons.code',
                                'coupons.details',
                                'coupons.discount',
                                'coupons.startdate',
                                'coupons.enddate',
                                'coupons.discounttype',
                                'coupons.noofusage'
                            )
                            ->distinct()
                            ->get();

                            // dd($sGetAllCoupons) ;


                if($sGetAllCoupons){
                    return response()->json(['status' => true , 'data'=> $sGetAllCoupons ]) ;
                }else{
                    return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
                }

        }catch(Exception $e){
            // echo  $e->getMessage();die;
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
        
    }


    public function viewCouponUsersList(Request $req){
            try{

                $sId = $req->query('couponId') ;

                if(!$sId){
                    return redirect()->route('customer.admin_panel') ;
                }

                $sCoup = CouponsModel::where('id' ,  $sId)->select('code')->first() ;


                return view('view_coupons_users_list' , ['code' => $sCoup , 'couponid' => $sId ]) ;

                
            }catch(Exception $e){
                // echo  $e->getMessage();die;
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
        
    }


    //! fetch coupons detail 
    public function fetchCouponsListForUsers(Request $req){
        try{

                    $sId = $req->couponId ;

                    $sFetchCoupons = DB::table('coupons')
                                    ->leftJoin('couponsuses', 'coupons.id', '=', 'couponsuses.couponid')
                                    ->leftJoin('fuud_registered_users as  user_details', 'user_details.reg_user_id', '=', 'couponsuses.userid')
                                    ->leftJoin('restaurants as  rest', 'rest.id', '=', 'couponsuses.restroid')
                                    ->leftJoin('fuud_booking_management as  book', 'book.user_id', '=', 'user_details.reg_user_id')
                                    ->select('coupons.*','rest.name as restName' ,'book.booked_date' , 'book.booked_date' ,'book.bussiness_hour_time','book.bussiness_hour_day' ,'user_details.reg_user_fname' ,'user_details.reg_user_lname' ,'user_details.reg_user_phone' ,
                                    'user_details.reg_user_email')
                                    ->where('coupons.id', $sId)
                                
                                    ->orderBy('coupons.startdate', 'desc')
                                    ->get();


            if($sFetchCoupons){
                return response()->json(['status' => false , 'data'=> $sFetchCoupons ]) ;
            }else{
                return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
            }
                        
            }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg'=> config('workflow.E2') ]) ;
        }
    }


}
