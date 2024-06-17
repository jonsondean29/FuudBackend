<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\RestaurantManagementModel;
use App\Models\ShiftScheduleModel;
use App\Models\ShiftTimingModel;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShiftTimeManagement extends Controller
{

    //! define the table names globally 
    private $sScheduleTable = 'restaurant_shift_schedule' ;
    private $sTimeTable = 'restaurant_shift_timing' ;
    private $sRest  = 'restaurants' ;
    private $sBusinnessHours   = 'restaurant_business_hours' ;


    public function addRestaurantOpenHours(Request $req){

        try{

            $sRestId = isset($req->restId) ? $req->restId :  0 ;

            return view('add_open_hours' , ['restId' =>  $sRestId ]) ;

        }catch(Exception $e){

            ErrorLogger::logError($e->getMessage());
            return response()->json(['status'=> false  ,'msg' =>  config('workflow.E2') ]) ;
            
        }
   
    }

    //! insert the timing here
    public function registershiftTimingData(Request $req){


     try{
        //! add data into the shift schedule 
        $sRestId = $req->restaurant_id ;
        // dd($req->all()) ;addRestaurantOpenHours

        $sAddedBy = session('customer_id') ;
        $sDeleted = '1' ;
        
        $sShiftScheduleModel = new ShiftScheduleModel() ;
        $sShiftScheduleModel->restaurant_id =  $sRestId  ;
        $sShiftScheduleModel->added_by  =  $sAddedBy  ;
        $sShiftScheduleModel->deleted  =  $sDeleted  ;

        $sShiftScheduleModel->save() ;
        $lastInsertedSchedule = $sShiftScheduleModel->id;

         if($lastInsertedSchedule){

            $sDaysData  = $req->all() ;
            // Filter the keys to include only those that start with a day name
            $dayKeys = array_filter(array_keys($sDaysData), function($key) {
               return strpos($key, '_startTime') !== false || strpos($key, '_endTime') !== false;
            });

             // Create the associative array
             $sDays = [];
             foreach ($dayKeys as $key) {    
                  $sDays[$key] = $sDaysData[$key];
             } 
    
            
            $sShiftTiming = new ShiftTimingModel() ;
            $sShiftTiming->schedule_id   =  $lastInsertedSchedule  ;
            $sShiftTiming->monday_start_time   = isset($sDays['monday_startTime'])  ?  $sDays['monday_startTime']  : NULL ;
            $sShiftTiming->monday_end_Time  =  isset($sDays['monday_endTime'])   ?  $sDays['monday_endTime']  : NULL ;
            $sShiftTiming->tuesday_start_Time   = isset($sDays['tuesday_startTime']) ?  $sDays['tuesday_startTime']  : NULL ;
            $sShiftTiming->tuesday_end_Time  = isset( $sDays['tuesday_endTime'] ) ?  $sDays['tuesday_endTime']  : NULL ;
            $sShiftTiming->wednesday_start_Time   = isset(  $sDays['wednesday_startTime'] ) ?  $sDays['wednesday_startTime']  : NULL ;
            $sShiftTiming->wednesday_end_Time  =  isset( $sDays['wednesday_endTime'])  ?  $sDays['wednesday_endTime']  : NULL ;
            $sShiftTiming->thursday_start_Time   = isset( $sDays['thursday_startTime'])  ?  $sDays['thursday_startTime']  : NULL ;
            $sShiftTiming->thursday_end_Time  = isset(  $sDays['thursday_endTime'])  ?  $sDays['thursday_endTime']  : NULL ;

            $sShiftTiming->friday_start_Time   =  isset($sDays['friday_startTime'] )  ?  $sDays['friday_startTime']  : NULL ;
            $sShiftTiming->friday_end_Time  =  isset( $sDays['friday_endTime'])   ?  $sDays['friday_endTime']  : NULL ;
            $sShiftTiming->saturday_start_Time   =  isset($sDays['saturday_startTime'])   ?  $sDays['saturday_startTime']  : NULL ;
            $sShiftTiming->saturday_end_Time  =  isset( $sDays['saturday_endTime'])   ?  $sDays['saturday_endTime']  : NULL ;
            $sShiftTiming->sunday_start_Time  =  isset( $sDays['sunday_startTime'])   ?  $sDays['sunday_startTime']  : NULL ;
            $sShiftTiming->sunday_end_Time  =  isset( $sDays['sunday_endTime'] )  ?  $sDays['sunday_endTime']  : NULL ;
            $sShiftTiming->deleted  =  '1' ;
            $sLastInsertedTime = $sShiftTiming->save() ;

            if($sLastInsertedTime){
                session(['msg' => config('workflow.S1')]) ;
                return redirect()->back() ;
            }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
             }
          }
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
          
        }

    public function viewAvailableTime(){
        return view('view_open_hours') ;
    }
    
    public function fetchAvailableTime(){

        try{
            
            if(session('parent_id') !== null && session('parent_id')){
                $sSql = DB::table("{$this->sScheduleTable} as shift")
                        ->leftJoin("{$this->sTimeTable} as time", 'shift.id', '=', 'time.schedule_id')
                         ->leftJoin("{$this->sRest } as res" , function($join) {
                            $join->on(DB::raw("FIND_IN_SET(res.id, fuud_restaurant_users.user_rest_mapping)"), '>', DB::raw("0"));
                        })
                        // ->where('shift.added_by', '=', session('parent_id'))
                        ->where('shift.deleted', '=',  '1' )
                        ->where('time.deleted', '=',  '1' )
                        ->select('shift.restaurant_id' ,'res.name as restaurantName' ,'time.*')->get() ;
               
                        if($sSql){
                            return  $sSql ;
                        }else{
                            session(['msg' => config('workflow.E1')]) ;
                            return false ;
                        }
            

        }else {
            
                $sSql = DB::table("{$this->sScheduleTable} as shift")
                        ->leftJoin("{$this->sTimeTable} as time", 'shift.id', '=', 'time.schedule_id')
                        ->leftJoin("{$this->sRest} as res" ,'res.id' ,'=' , 'shift.restaurant_id') ;

                if(session('customer_type') == 2){
                    $sSql->where('res.added_by', '=', session('customer_id')) ;
                }

                $sResult = $sSql->select('shift.restaurant_id' ,'res.name as restaurantName' ,'time.*')->get() ;
                

                if($sResult){
                    return  $sResult ;
                }else{
                    session(['msg' => config('workflow.E1')]) ;
                    return false ;
                }
        }
         
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
    
        }
    }


    //! fetch restaurants list that are not yet mapped  for any time
    public function fetchRestaurantTimeMapping(Request $req){

        
        try{
            if($req->key && $req->key === 'AvalForTime'){


                if(session('parent_id') !== null){
              
                    $sUsersMappedRest =  DB::table('fuud_restaurant_users as users')
                             ->select( 'restaurants.*')
                        
                             ->leftJoin('restaurants', function($join) {
                                 $join->on(DB::raw("FIND_IN_SET(restaurants.id, users.user_rest_mapping)"), '>', DB::raw("0"));
                             })
                             ->leftJoin("{$this->sScheduleTable} as shift", 'restaurants.id', '=', 'shift.restaurant_id')
                             ->select('restaurants.*', 'shift.added_by')
                             ->whereNull('shift.restaurant_id') 
                             ->orWhere('shift.deleted' ,'=' ,'0')
                             ->where('restaurants.added_by' ,session('parent_id'))
                             ->orderBy('restaurants.id','desc')
                             ->get();
     
                     return  $sUsersMappedRest ;
                 }   



                 //! here for the super admin and the owner

                 $sRest =  DB::table('restaurants as res')
                           ->leftJoin("{$this->sScheduleTable} as shift", 'res.id', '=', 'shift.restaurant_id');


                 if(session('customer_type') === 2){
                    $sRest->where('res.added_by', session('customer_id')) ;
                           
                 }
                  
                    $sResult = $sRest->select('res.*', 'shift.added_by')->whereNull('shift.restaurant_id') 
                                ->orWhere('shift.deleted' ,'=' ,'0') 
                                ->where('res.deleted', '1')
                                ->orderBy('res.id','desc')
                                ->get();


                    return  $sResult ;      


                
            }

        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
            
        }
    }


    //! removed the time mapped from the list
    public function removeRestaurantTimeMapping(Request $req){
     

        try{
                $sId = $req->scheduleId  ;

            if($sId){

                $sFindShiftSchedule = ShiftScheduleModel::find($sId)  ;
                // $sFindShiftSchedule->deleted = '0' ;
                $sDeleted = false ;
                if ($sFindShiftSchedule !== null) {
                    $sDeleted =   $sFindShiftSchedule->delete();
                }
                

                if($sDeleted){
                    $sFlagDeleted = ShiftTimingModel::where('schedule_id', $sId)->delete() ;
                        return response()->json(['status'=> true ,'is_deleted' => true]) ;
           
                    
                }else{
                    return response()->json(['status'=> false  ,'msg' =>  config('workflow.E1') ]) ;
                }
                
              }
            
        }catch(Exception $e){

            ErrorLogger::logError($e->getMessage());
            return response()->json(['status'=> false  ,'msg' =>  config('workflow.E2') ]) ;
            
        }
    }


    //! update open hours record
    public function updateOpenHours(Request $req){
        try{

            $sId = $req->query('timeId') ;

            $sShiftTime = ShiftScheduleModel::leftJoin("{$this->sTimeTable} as stime", 'stime.schedule_id', '=', "{$this->sScheduleTable}.id")
                                             ->leftJoin("{$this->sRest} as rest" ,"{$this->sScheduleTable}.restaurant_id" , "=" ,"rest.id")
                                            ->where("{$this->sScheduleTable}.id" , $sId)
                                            ->where("stime.schedule_id" , $sId)
                                             ->select("{$this->sScheduleTable}.*", "stime.*" ,"rest.name as rest_name")
                                             ->get();
            
                    
            return view('update_open_hours' ,['formData' => $sShiftTime ]) ;
            
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
        
     }

    }


    //! modify the added shift time data
    public function modifyRestaurantTimeMapping(Request $req){

        try{
            $sShiftId =$req->id ;
            $sTimeId =$req->time_id ;

             // Fetch the record you want to update
             $sShift = ShiftScheduleModel::findOrFail($sShiftId);
             $sShift->restaurant_id = $req->restaurant_id ;
             $sShift->added_by = session('customer_id') ;
             $sUpdatedId = $sShift->update() ;
             


             if( $sUpdatedId){

                $sTimingTable = ShiftTimingModel::findOrFail($sTimeId);
                $sDaysData  = $req->all() ;
            
                // Filter the keys to include only those that start with a day name
                $dayKeys = array_filter(array_keys($sDaysData), function($key) {
                   return strpos($key, '_startTime') !== false || strpos($key, '_endTime') !== false;
                });
    
                 // Create the associative array
                 $sDays = [];
                 foreach ($dayKeys as $key) {    
                      $sDays[$key] = $sDaysData[$key];
                 } 


                 $sTimingTable->monday_start_time   = isset($sDays['monday_startTime'])  ?  $sDays['monday_startTime']  : NULL ;
                 $sTimingTable->monday_end_Time  =  isset($sDays['monday_endTime'])   ?  $sDays['monday_endTime']  : NULL ;
                 $sTimingTable->tuesday_start_Time   = isset($sDays['tuesday_startTime']) ?  $sDays['tuesday_startTime']  : NULL ;
                 $sTimingTable->tuesday_end_Time  = isset( $sDays['tuesday_endTime'] ) ?  $sDays['tuesday_endTime']  : NULL ;
                 $sTimingTable->wednesday_start_Time   = isset(  $sDays['wednesday_startTime'] ) ?  $sDays['wednesday_startTime']  : NULL ;
                 $sTimingTable->wednesday_end_Time  =  isset( $sDays['wednesday_endTime'])  ?  $sDays['wednesday_endTime']  : NULL ;
                 $sTimingTable->thursday_start_Time   = isset( $sDays['thursday_startTime'])  ?  $sDays['thursday_startTime']  : NULL ;
                 $sTimingTable->thursday_end_Time  = isset(  $sDays['thursday_endTime'])  ?  $sDays['thursday_endTime']  : NULL ;
     
                 $sTimingTable->friday_start_Time   =  isset($sDays['friday_startTime'] )  ?  $sDays['friday_startTime']  : NULL ;
                 $sTimingTable->friday_end_Time  =  isset( $sDays['friday_endTime'])   ?  $sDays['friday_endTime']  : NULL ;
                 $sTimingTable->saturday_start_Time   =  isset($sDays['saturday_startTime'])   ?  $sDays['saturday_startTime']  : NULL ;
                 $sTimingTable->saturday_end_Time  =  isset( $sDays['saturday_endTime'])   ?  $sDays['saturday_endTime']  : NULL ;
                 $sTimingTable->sunday_start_Time  =  isset( $sDays['sunday_startTime'])   ?  $sDays['sunday_startTime']  : NULL ;
                 $sTimingTable->sunday_end_Time  =  isset( $sDays['sunday_endTime'] )  ?  $sDays['sunday_endTime']  : NULL ;

                 $sTimingTable->deleted  =  '1' ;
                 $sResult = $sTimingTable->update() ;
                //   $sResult = $sTimeingTable->update($sDays);
                //   echo "Updated " ;
                //   print_r( $sResult) ;die;
                  if( $sResult ){
                    session(['msg' => config('workflow.S2')]) ;
                    return redirect()->back() ;
                 }else{
                    session(['msg' => config('workflow.E1')]) ;
                    return redirect()->back() ;
                 }

             }
           //  dd( $req) ;

        }catch(Exception $e){

            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
        
     }
    }
    
    //! get time management
    public function fetchTimeSlotForRestaurant(Request $req) {
        
        $sRestId =  $req->rest_id ;
       // $sDay = isset($req->day) ? $req->day : NULL  ;
        
        try{
            $sGetTimeSlot = DB::table("{$this->sScheduleTable} as shift")
                        ->leftJoin("{$this->sTimeTable} as slot" , 'shift.id' , '=' , 'slot.schedule_id' )
                        ->where("shift.restaurant_id" , $sRestId)
                        ->where("shift.deleted" , '1')
                        // ->where('shift.added_by' ,session('customer_id'))
                        // ->where(function($query) {
                        //     $query->where('shift.added_by', session('customer_id'))
                        //     ->orWhere('shift.added_by', session('parent_id'));
                        // })        
                        ->get() ;
                        
                    
                        
                    if($sGetTimeSlot->count() !== 0)
                        return response()->json(['status' => true , 'timeSlots' => $sGetTimeSlot]) ;
                    
                    else return response()->json(['status' => false , 'timeSlots' => []]) ;
                    
        }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,  'timeSlots' => $e->getMessage()]) ;
                    
        }
        
    }


    //!==================time slots start here ====================

    public function addSlotsForTimePage(){
        return view('add_time_slots') ;
    }

    public function addBussinessHoursSlot(Request $req){
   
            
        try{

            $sSlotTimes = $req->slot ;
            $stimeInterval = isset($req->timeInterval)  ? $req->timeInterval  : false ;
            
            //! check if  [rest , day , time] same exit then restrict
            // dd($sSlotTimes) ;
            $sFilterTimes = [] ;

            if($stimeInterval){
                // array_push($sFilterTimes)
                        foreach($sSlotTimes as $key => $val){
                            $sGet = DB::table("{$this->sBusinnessHours}")
                                    ->where('restaurant_id',$req->restId )
                                    ->where('day_of_week' , strtolower($req->day))
                                    ->where('slot_time' , $val)
                                    ->where('added_by' , session('customer_id') )
                                    ->get() ;

                            if( $sGet->count() <= 0){
                                // return response()->json(['status' => false , 'error' => "Duplicate Entry  {$val}. Please Add Unique Slot "]) ;
                                array_push($sFilterTimes ,  $val) ;
                            }
                    }

                    $sSlotTimes = $sFilterTimes ;
            }else{

                    foreach($sSlotTimes as $key => $val){
                            $sGet = DB::table("{$this->sBusinnessHours}")
                                    ->where('restaurant_id',$req->restId )
                                    ->where('day_of_week' , strtolower($req->day))
                                    ->where('slot_time' , $val)
                                    ->where('added_by' , session('customer_id') )
                                    ->get() ;

                            if( $sGet->count() > 0){
                                return response()->json(['status' => false , 'error' => "Duplicate Entry  {$val} for $req->day. Add Unique Slot "]) ;
                            }
                    }
            }


            $sAddBussinessData = '' ;
            if(count($sSlotTimes) > 0){
                    foreach($sSlotTimes as $key => $val){

                        $sAddBussinessData = DB::table("{$this->sBusinnessHours}") 
                                            ->insert([
                                                "restaurant_id" => $req->restId ,
                                                "shift_name"  => $req->shift_name ,
                                                "day_of_week" => strtolower($req->day) ,
                                                "slot_time" => $val ,
                                                'added_by'  => session('customer_id') ,
                                                'created_at' => now(),
                                                'updated_at' => now()
                                            ]);
                        }
                            if($sAddBussinessData){
                                return response()->json(['status' => true]) ;
                            }else{
                                return response()->json(['status' => false ,'error' => config('workflow.E1') ]) ;
                            }
            }else{
                return response()->json(['status' => false ,'error' => "No Slots Left of ". ucfirst($req->day)  ." for the  Interval." ]) ;
            }
                                
        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'error' => config('workflow.E2') ]) ;
                 
     }
    }

    //! fethc the bussiness hours 
    public function fetchBussinessHorus(Request $req){
        
        try{
            $sRestId  =  $req->rest_id ;
            $sDay  =  $req->day ;

            $sGetAllSevenDays = isset($req->getAllSevenDays) ? $req->getAllSevenDays : false  ; 
            $sNextSevenDays = array();
              
            for ($i = 0; $i < 7; $i++) {
                $sNextSevenDays[] = strtolower( date('l', strtotime("$sDay +$i day")));
            }


            //! get single Day only 
            $sGetBussinessHours = '' ;

            if($sGetAllSevenDays){
                $sGetBussinessHours = DB::table("{$this->sBusinnessHours}")
                                    ->where('restaurant_id', $sRestId)
                                    ->whereIn('day_of_week',$sNextSevenDays )
                                    ->select('*')
                                    ->orderByRaw("FIELD(day_of_week, '" . implode("','", $sNextSevenDays) . "')")
                                    ->orderBy('slot_time', 'asc')
                                    ->get() ;
            }else{
                $sGetBussinessHours = DB::table("{$this->sBusinnessHours}")
                                    ->where('restaurant_id', $sRestId)
                                    ->where('day_of_week', strtolower($sDay))
                                    ->select('*')
                                    ->orderBy('slot_time', 'asc')
                                    ->get() ;
            }
                            if( $sGetBussinessHours->count() > 0){
                                return response()->json(['status' => true , 'data' => $sGetBussinessHours]) ;
                            }else{
                                return response()->json(['status' => false , 'error' => config('workflow.E1')  ]) ;
                            }
            
        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'error' => config('workflow.E2') ]) ;
                 
     }
    }

    //! remove bussiness hours for days 
    public function removeBussinessHoursForDay(Request $req){

        try{
            $sRestId = $req->rest_id ;
            $sDay = strtolower($req->day) ;
            $sTimeSlot = $req->timeSlot ;
            
            $sRemove = DB::table('restaurant_business_hours')
                       ->where('restaurant_id' , $sRestId)
                       ->where('day_of_week' , $sDay)
                       ->where('slot_time' , $sTimeSlot)
                       ->where('added_by' , session('customer_id'))
                       ->delete() ;

                       if($sRemove){
                         return response()->json(['status' => true]) ;
                       }else{
                         return response()->json(['status' => false , 'error' => config('workflow.E1') ]) ;
                       }
            
        }catch(Exception $e){
            
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'error' => config('workflow.E2') ]) ;
    
     }
    }

    //! fetch avaibale restaurant Time Mapping 
    public function fetchReservDataWithSlug(Request $req){
        try{

            // dd($req->all()) ;
            $getReservSlug = $req->rest_id ;
            $getSelectedDate = $req->getSelectedDate ;
            $getWeekofDay = $req->getWeekofDay ;



            $sGetAvailableTimeSlots =  DB::table('restaurants as rest') 
                                        ->leftJoin("{$this->sBusinnessHours} as buss" ,'rest.id' ,'=' , 'buss.restaurant_id')
                                        ->select('rest.id as rest_id' , 'rest.name as rest_name' , 'rest.lat' ,'rest.lng' , 'buss.*')
                                        ->where('rest.id' ,'=' , $getReservSlug)
                                        ->where('buss.day_of_week' ,'=' , $getWeekofDay)
                                        ->orderByRaw("DATE_FORMAT(buss.slot_time, '%Y-%m-%d %H:%i:%s')")
                                        ->get() ;

          
                    //!get next 7 days date and weekday
                    $selectedDateTime = new DateTime($getSelectedDate);



                    $predictedDates = array();
                    
                                        
                    $selectedDateTime->modify("+1 day");

                    for ($i = 1; $i <= 7 ; $i++) {
                        $predictedDates[] = array(
                            'date' => $selectedDateTime->format('d-m-Y'),
                            'weekday' => $selectedDateTime->format('l')
                        );
                        $selectedDateTime->modify("+1 day");
                    }
         
                    $sPredicdateDate = [] ;
                    foreach ($predictedDates as $predictedDate) {
                        // Get the predicted date and weekday
                        $predictedDateString = $predictedDate['date'];
                        $predictedWeekday = strtolower($predictedDate['weekday']);
                    
                        // Get the data from the query corresponding to the predicted date
                        $sGetNextAvailableSlots = DB::table('restaurants as rest')
                            ->leftJoin("{$this->sBusinnessHours} as buss", 'rest.id', '=', 'buss.restaurant_id')
                            ->select('rest.id as rest_id', 'rest.name as rest_name', 'rest.lat', 'rest.lng', 'buss.*')
                            ->where('rest.id', '=', $getReservSlug)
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

}