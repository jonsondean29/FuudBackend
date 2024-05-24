<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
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
            

            $sValidatedData = $req->validate([
                'code' => 'required|string|max:255',
                'details' => 'nullable',
                'restroid' => 'nullable',
                'startdate' => 'required|date',
                'enddate' => 'required|date',
                'discount'  => 'required|integer' ,
                'noofusage' =>  'required|integer' ,
                'discounttype'  => 'required|string' ,
                'markAllRestaurants' => 'nullable' ,
                'type'  => 'nullable' ,

            ]);

            
            $sGetallRestroid = [] ;


            if(isset($sValidatedData['restroid'])){
                $sGetallRestroid =  $sValidatedData['restroid'] ;
            }

            if($sValidatedData['noofusage'] == 0){
                $sValidatedData['type'] =  'unlimited' ;
            }

            if(isset($sValidatedData['markAllRestaurants']) && $sValidatedData['markAllRestaurants'] === 'on' ){
                $sValidatedData['all_restro_selected'] =  '1' ;
            }


            $sValidatedData['restroid'] =  0 ;

            $sValidatedData['created_by'] = session('customer_id') ;
            $sValidatedData['createdon'] = date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['startdate'] =  date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['enddate'] = date('Y-m-d' , strtotime($sValidatedData['enddate'])) ;

            $sResult = CouponsModel::create($sValidatedData)   ;

            if($sResult){
                
                if(isset($sValidatedData['markAllRestaurants']) && $sValidatedData['markAllRestaurants'] === 'on' ){
                    $sGeAllRest  = RestaurantManagementModel::pluck('id')->toArray();

                    foreach ($sGeAllRest as $key => $value) {
                            $sAdd = DB::table("{$this->sCouponMapping}")
                                    ->insert([
                                        'restaurantid' => (int)$value ,
                                        'couponId'  =>  $sResult->id ,
                                    ]);
                    }
                    

                }else{
                    foreach ($sGetallRestroid as $key => $value) {
                        $sAdd = DB::table("{$this->sCouponMapping}")
                                ->insert([
                                    'restaurantid' => (int)$value ,
                                    'couponId'  =>  $sResult->id ,
                                ]);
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
    public function fetchAllCouponsList(){
        try{

            $sFetchCoupons =  CouponsModel::orderBy('startdate', 'desc')
                              ->get();

            if($sFetchCoupons){
                return response()->json(['status' => true , 'data'=> $sFetchCoupons ]) ;
            }else{
                return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
            }


        }catch(Exception $e){
            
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
                'noofusage' =>  'required|integer' ,
                'discounttype'  => 'required|string' ,
                // 'markAllRestaurants' => 'nullable' ,
                'type'  => 'nullable' ,
               
            ]);
            
            $sGetallRestroid = [] ;

            // dd($sValidatedData['markAllRestaurants']) ;
            $sMarkAllRestaurants = $req->markAllRestaurants ;

            if(isset($sValidatedData['restroid'])){
                $sGetallRestroid =  $sValidatedData['restroid'] ;
            }
            // dd($sGetallRestroid) ;

            if($sValidatedData['noofusage'] == 0){
                $sValidatedData['type'] =  'unlimited' ;
            }

            if(isset($sMarkAllRestaurants) && $sMarkAllRestaurants  === 'on' ){
                $sValidatedData['all_restro_selected'] =  '1' ;
            }


            $sValidatedData['restroid'] =  0 ;

            $sValidatedData['created_by'] = session('customer_id') ;
            $sValidatedData['createdon'] = date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['startdate'] =  date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['enddate'] = date('Y-m-d' , strtotime($sValidatedData['enddate'])) ;
          
            $sResult = CouponsModel::where('id' , $sId )->update($sValidatedData)   ;

            if($sResult){

                $sDeleteOldMapping =  DB::table($this->sCouponMapping)->where('couponId' , $sId )->delete();
                
                if( isset($sMarkAllRestaurants)){
                    $sGeAllRest  = RestaurantManagementModel::pluck('id')->toArray();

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


            $sRestID = $req->id;

            $usageCounts = DB::table('couponsuses')
                ->select('rc.couponId', 'rc.restaurantid', DB::raw('COUNT(couponsuses.id) as usage_count'))
                ->leftJoin("{$this->sCouponMapping} as rc", 'couponsuses.restroid', '=', 'rc.restaurantid')
                ->groupBy('rc.couponId', 'rc.restaurantid');

            // Main query
            $sGetAllCoupons = CouponsModel::leftJoin("{$this->sCouponMapping} as rc", 'rc.couponId', '=', 'coupons.id')
                ->leftJoinSub($usageCounts, 'usage_counts', function ($join) {
                    $join->on('coupons.id', '=', 'usage_counts.couponId')
                        ->on('rc.restaurantid', '=', 'usage_counts.restaurantid');
                })
                ->leftJoin('couponsuses as cuses', 'cuses.restroid', '=', 'rc.restaurantid')
                ->where('rc.restaurantid', $sRestID)
                ->whereRaw('DATE(coupons.startdate) <= ?', [Carbon::now()->toDateString()])
                ->whereRaw('DATE(coupons.enddate) >= ?', [Carbon::now()->toDateString()])
                ->where('coupons.noofusage', '>', 0) 
                ->where(function ($query) {
                    $query->whereNull('usage_counts.usage_count')
                        ->orWhere(function ($query) {
                            $query->whereColumn('usage_counts.usage_count', '<=', 'coupons.noofusage')
                                    ->where('usage_counts.restaurantid', '=', 'rc.restaurantid'); // Ensure usage count matches restaurant
                        });
                })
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
                ->get();



                if($sGetAllCoupons){
                    return response()->json(['status' => true , 'data'=> $sGetAllCoupons ]) ;
                }else{
                    return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
                }

        }catch(Exception $e){
            echo  $e->getMessage();die;
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
        
    }
}
