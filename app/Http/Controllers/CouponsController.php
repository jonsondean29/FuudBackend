<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\CouponsModel;
use Exception;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Calculation\Financial\Coupons;

class CouponsController extends Controller
{
    public function openCouponAddPage(){

        return view('add_coupon') ;
    }

    public function registerCouponsRestaurantData(Request $req){

        try{
            
            // dd($req->all()) ;
            $sValidatedData = $req->validate([
                'code' => 'required|string|max:255',
                'details' => 'nullable',
                'restroid' => 'required|integer',
                'startdate' => 'required|date',
                'enddate' => 'required|date',
                'discount'  => 'required|integer' ,
               
            ]);

            // 'created_at' and 'updated_at' 

            $sValidatedData['created_by'] = session('customer_id') ;
            $sValidatedData['createdon'] = now() ;
            $sValidatedData['startdate'] =  date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['enddate'] = date('Y-m-d' , strtotime($sValidatedData['enddate'])) ;
            // $sValidatedData['created_at'] = now() ;
            // $sValidatedData['updated_at'] = now() ;
            $sResult = CouponsModel::create($sValidatedData)   ;

            if($sResult){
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
                return response()->json(['status' => true , 'is_deleted'=> true ]) ;
            }else{
                return response()->json(['status' => false , 'msg'=> config('workflow.E1') ]) ;
            }

        }catch(Exception $e){
            
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg'=> config('workflow.E2') ]) ;
          }

    }


    public function updateSingleCouponData(Request $req){
        try{
            $sId = $req->couponId ;

            $sCoupon = CouponsModel::where('id'  , $sId)->first() ;

            if($sCoupon){
                return view('update_coupon_data' , ['data' => $sCoupon]) ;
            }
            
        }catch(Exception $e){
            
            ErrorLogger::logError($e->getMessage());
            return response()->back() ;
          }
    }

    //! modify coupon data
    public function modifySingleCouponData(Request $req){
        try{

            $sId =  $req->couponId ;
            $sValidatedData = $req->validate([
                'code' => 'required|string|max:255',
                'details' => 'nullable',
                'restroid' => 'required|integer',
                'startdate' => 'required|date',
                'enddate' => 'required|date',
                'discount'  => 'required|integer' ,
               
            ]);

            $sValidatedData['startdate'] =  date('Y-m-d' , strtotime($sValidatedData['startdate'])) ;
            $sValidatedData['enddate'] = date('Y-m-d' , strtotime($sValidatedData['enddate'])) ;
          
            $sResult = CouponsModel::where('id' , $sId )->update($sValidatedData)   ;

            if($sResult){
                session(['msg' => config('workflow.S2')]) ;
                return redirect()->back() ;
            }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
            }

        }catch(Exception $e){
           
            
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }

    }
}
