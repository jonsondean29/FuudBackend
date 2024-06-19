<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\CountriesModel;
use App\Models\RegistrationUserModel;
use DateTime;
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

    //! fetch reservation slug's date 
    public function fetchReservDataWithSlug(Request $req){
        try{

            // dd($req->all()) ;
            
            $getReservSlug = $req->getReservSlug ;
            $getSelectedDate = $req->getSelectedDate ;
            $getWeekofDay = $req->getWeekofDay ;
            // $getSelectedTime = $req->getSelectedTime ;
            // $noOfGuests = $req->noOfGuests ;
            // $GetCurrTime = $req->getCurrTime ;
            // dd($getSelectedDate ,  $getWeekofDay )   ;


            $sGetAvailableTimeSlots =  DB::table('restaurants as rest') 
                                        ->leftJoin("{$this->sBuss} as buss" ,'rest.id' ,'=' , 'buss.restaurant_id')
                                        ->select('rest.id as rest_id' , 'rest.name as rest_name' , 'rest.lat' ,'rest.lng' , 'buss.*')
                                        ->where('rest.slug' ,'=' , $getReservSlug)
                                        ->where('buss.day_of_week' ,'=' , $getWeekofDay)
                                        ->orderByRaw("DATE_FORMAT(buss.slot_time, '%Y-%m-%d %H:%i:%s')")
                                        ->get() ;

                    //!get next 7 days date and weekday
                    $selectedDateTime = new DateTime($getSelectedDate);
                    $weekDayNumber = $selectedDateTime->format('N');
                    $currentWeekDayNumber = (int) date('N');


                    $predictedDates = array();
                    
                                        
                    $selectedDateTime->modify("+1 day");

                    for ($i = 1; $i <= 7 ; $i++) {
                        $predictedDates[] = array(
                            'date' => $selectedDateTime->format('d-m-Y'),
                            'weekday' => $selectedDateTime->format('l')
                        );
                        $selectedDateTime->modify("+1 day");
                    }
                 //   dd($predictedDates) ;
                    $sPredicdateDate = [] ;
                    foreach ($predictedDates as $predictedDate) {
                        // Get the predicted date and weekday
                        $predictedDateString = $predictedDate['date'];
                        $predictedWeekday = strtolower($predictedDate['weekday']);
                    
                        // Get the data from the query corresponding to the predicted date
                        $sGetNextAvailableSlots = DB::table('restaurants as rest')
                            ->leftJoin("{$this->sBuss} as buss", 'rest.id', '=', 'buss.restaurant_id')
                            ->select('rest.id as rest_id', 'rest.name as rest_name', 'rest.lat', 'rest.lng', 'buss.*')
                            ->where('rest.slug', '=', $getReservSlug)
                            ->where('buss.day_of_week', '=', $predictedWeekday)
                          //  ->whereDate('buss.slot_time', '=', $predictedDateString) // Filter by predicted date
                            ->orderByRaw("DATE_FORMAT(buss.slot_time, '%Y-%m-%d %H:%i:%s')")
                            ->get();
                    
                        // Store the predicted date, weekday, and corresponding data in an array
                        $sPredicdateDate[] = array(
                            'date' => $predictedDateString,
                            'weekday' => $predictedWeekday,
                            'slots' => $sGetNextAvailableSlots // Data from the query
                        );
                    }



            if($sGetAvailableTimeSlots){
                return response()->json(['status' => true  , 'data' => $sGetAvailableTimeSlots , 'predictedData' => $sPredicdateDate ]) ;
            }else{
                return response()->json(['status' => true  , 'msg' => config('workflow.E1') ]) ;
            }

        }catch(Exception $e){
              ErrorLogger::logError($e->getMessage());
              return response()->json(['status' => true  , 'msg' => config('workflow.E2') ]) ;
           }
     }


    //! end user successfull page
    public function showEndUserSuccessfullPage(Request $req){

        $sBookingId =  $req->query('bookId') ;
        if(!$sBookingId){
            return response('Page Not Found!!', 404);
        }

        $sGetuser = DB::table("fuud_registered_users as reg")->leftJoin("fuud_booking_management as book" , 'reg.reg_user_id','=','book.user_id')
                    ->leftJoin('restaurants as rest' ,'rest.id','=','reg.rest_id')
                    ->select('rest.name as restname' ,'rest.lat','rest.lng' , 'book.booking_unique_id' ,'book.bussiness_hour_time' ,'book.bussiness_hour_day' ,'book.booked_date')
                    ->where('book.booking_unique_id' , $sBookingId)->first() ;



        return view('enduserBooking.end_user_book_successs', ['data' => $sGetuser]) ;
    }

    //! fetch restaurant using the slug

    public function fetchRestaurantDataUsingSlug(Request $req){
        try{
            $sGetReservSlug = $req->slug ;
            $sRestDetails =  DB::table('restaurants as rest') 
                        ->where('rest.slug' ,'=' , $sGetReservSlug)
                        ->get() ;

                // dd($sRestDetails[0]->docuntry);
                foreach ($sRestDetails as $key => $value) {
                    $sGetCountry =   CountriesModel::whereRaw('LOWER(short_name) = ?', [strtolower($value->docuntry)])->select('country_name')->first();
                    $value->docuntry = $sGetCountry->country_name ;
                }

                if($sRestDetails){
                    return response()->json(['status' => true , 'data' => $sRestDetails ]) ;
             
                }else{
                    return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;
                }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false  , 'msg' => config('workflow.E5') ]) ;
         }
    }


            //! check end user registered email
            public function checkRegisteredEndUserEmail(Request $req){
                try{
                    $sRegemail = $req->email ;
    
                    $sUers =  RegistrationUserModel::where('reg_user_email', $sRegemail)->latest()->first();
    
    
    
                    if($sUers->count() > 0 ){
                        return response()->json(['status' => true , 'verified' => true , 'data' => $sUers  ]) ;  
                    }else{
                        return response()->json(['status' => true , 'verified' => false ]) ;  
                    }
    
    
                }catch(Exception $e){
                    // session(['msg' => config('workflow.E2')]) ;
                     ErrorLogger::logError($e->getMessage());
                     return response()->json(['status' => false , 'verified' => false ]) ;  
                
             }
            } 
    
}