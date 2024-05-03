<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EndUserBookingController extends Controller
{

    protected $sSche = 'restaurant_shift_schedule' ;
    protected $sTime = 'restaurant_shift_timing' ;
    protected $sBuss = 'restaurant_business_hours' ;
    
    public function endUserOpenBookingPage(Request $req , $dynamicSegment = null){
        if($dynamicSegment == null){
            return response('Not Found!!', 404);
        }

        return view('enduserBooking.end_user_calender' ,['reservSlug' => $dynamicSegment]) ;
    }

    public function fetchReservDataWithSlug(Request $req){
        try{

            // dd($req->all()) ;
            $getReservSlug = $req->getReservSlug ;
            $getSelectedDate = $req->getSelectedDate ;
            $getWeekofDay = $req->getWeekofDay ;
            $getSelectedTime = $req->getSelectedTime ;
            $noOfGuests = $req->noOfGuests ;

            $GetCurrTime = $req->getCurrTime ;



            $sGetAvailableTimeSlots =  DB::table('restaurants as rest') 
                                        ->leftJoin("{$this->sBuss} as buss" ,'rest.id' ,'=' , 'buss.restaurant_id')
                                        ->select('rest.id as rest_id' , 'rest.name as rest_name' , 'buss.*')
                                        ->where('rest.slug' ,'=' , $getReservSlug)
                                        ->where('buss.day_of_week' ,'=' , $getWeekofDay)
                                        // ->where('buss.slot_time' ,'>=' , $GetCurrTime)
                                        ->get() ;

            if($sGetAvailableTimeSlots){
                return response()->json(['status' => true  , 'data' => $sGetAvailableTimeSlots ]) ;
            }else{
                return response()->json(['status' => true  , 'msg' => config('workflow.E1') ]) ;
            }

        }catch(Exception $e){
              ErrorLogger::logError($e->getMessage());
              return response()->json(['status' => true  , 'msg' => config('workflow.E2') ]) ;
           }
     }
    // public function endUserSlotPage(){
        //     return view('enduserBooking.end_user_avalSlots') ;
        // }


    //! end user successfull page
    public function showEndUserSuccessfullPage(){
        return view('enduserBooking.end_user_book_successs') ;
    }
    
}