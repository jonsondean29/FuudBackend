<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\ShiftScheduleModel;
use App\Models\ShiftTimingModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShiftTimeManagement extends Controller
{

    //! define the table names globally 
    private $sScheduleTable = 'restaurant_shift_schedule' ;
    private $sTimeTable = 'restaurant_shift_timing' ;
    private $sRest  = 'restaurants' ;


    public function addRestaurantOpenHours(){
        return view('add_open_hours') ;
    }

    //! insert the timing here
    public function registershiftTimingData(Request $req){


     try{
        //! add data into the shift schedule 
        $sRestId = $req->restaurant_id ;
        $sShift = $req->shiftName ;
        $sAddedBy = session('customer_id') ;
        $sDeleted = '1' ;
        
        $sShiftScheduleModel = new ShiftScheduleModel() ;
        $sShiftScheduleModel->restaurant_id =  $sRestId  ;
        $sShiftScheduleModel->shift_name  =  $sShift  ;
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
            $sShiftTiming->monday_start_time   = $sDays['monday_startTime']  ;
            $sShiftTiming->monday_end_Time  =  $sDays['monday_endTime']  ;
            $sShiftTiming->tuesday_start_Time   = $sDays['tuesday_startTime']  ;
            $sShiftTiming->tuesday_end_Time  =  $sDays['tuesday_endTime']  ;
            $sShiftTiming->wednesday_start_Time   = $sDays['wednesday_startTime']  ;
            $sShiftTiming->wednesday_end_Time  =  $sDays['wednesday_endTime']  ;
            $sShiftTiming->thursday_start_Time   = $sDays['thursday_startTime']  ;
            $sShiftTiming->thursday_end_Time  =  $sDays['thursday_endTime']  ;

            $sShiftTiming->friday_start_Time   = $sDays['friday_startTime']  ;
            $sShiftTiming->friday_end_Time  =  $sDays['friday_endTime']  ;
            $sShiftTiming->saturday_start_Time   = $sDays['saturday_startTime']  ;
            $sShiftTiming->saturday_end_Time  =  $sDays['saturday_endTime']  ;
            $sShiftTiming->sunday_start_Time  =  $sDays['sunday_startTime']  ;
            $sShiftTiming->sunday_end_Time  =  $sDays['sunday_endTime']  ;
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



            $sSql = DB::table("{$this->sScheduleTable} as shift")
            ->leftJoin("{$this->sTimeTable} as time", 'shift.id', '=', 'time.schedule_id')
            ->leftJoin("{$this->sRest } as res", 'res.id', '=', 'shift.restaurant_id')
            ->where('shift.added_by', '=', session('customer_id'))
            ->where('shift.deleted', '=',  '1' )
            ->where('time.deleted', '=',  '1' )
            ->select('shift.shift_name','shift.restaurant_id' ,'res.name as restaurantName' ,'time.*')->get() ;
            
            if($sSql){
                // session(['msg' => config('workflow.S3')]) ;
                return  $sSql ;
            }else{
                session(['msg' => config('workflow.E1')]) ;
                return false ;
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
                $sSql = DB::table("{$this->sRest } as res")
                ->leftJoin("{$this->sScheduleTable} as shift", 'res.id', '=', 'shift.restaurant_id')
                ->where('res.added_by', session('customer_id'))
                ->where('res.deleted', '1')
                ->where(function ($query) {
                    $query->whereNull('shift.id')
                          ->orWhere(function ($subquery) {
                              $subquery->where('shift.deleted', '<>', '1')
                                       ->orWhereNull('shift.deleted');
                          });
                })
                ->select('res.*', 'shift.added_by')
                ->get();
    

                

                return $sSql  ;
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
                $sFlag = true ;
                
            if($sId){

                $sFindShiftSchedule = ShiftScheduleModel::findOrFail($sId)  ;
                $sFindShiftSchedule->deleted = '0' ;
                $sDeleted = $sFindShiftSchedule->save() ;

                if($sDeleted){
                    $sFindTimeSchedule = ShiftTimingModel::where('schedule_id' , $sId)->where('deleted' ,'1')->get()  ;

                    foreach ($sFindTimeSchedule as $data) {
                        $data->deleted = '0';
                        $sDeletedId = $data->save();

                        if($sDeletedId) $sFlag = true ;
                        else  $sFlag = false ;
                    }

                    if($sFlag){
                        return response()->json(['is_deleted' => true]) ;
                    }else{
                        session(['msg' => config('workflow.E1')]) ;
                        return redirect()->back() ;
                    }
                    
                }
                
              }
            
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
            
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
             $sShift->shift_name = $req->shift_name ;
             $sShift->restaurant_id = $req->restaurant_id ;
             $sShift->added_by = session('customer_id') ;
             $sShift->shift_name = $req->shift_name ;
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
    
                //  $sDays['schedule_id'] = $sShiftId ;
                //  $sDays['deleted'] = '1' ;
    
                 $sTimingTable->schedule_id   =  $sShiftId  ;
                 $sTimingTable->monday_start_time   = $sDays['monday_startTime']  ;
                 $sTimingTable->monday_end_Time  =  $sDays['monday_endTime']  ;
                 $sTimingTable->tuesday_start_Time   = $sDays['tuesday_startTime']  ;
                 $sTimingTable->tuesday_end_Time  =  $sDays['tuesday_endTime']  ;
                 $sTimingTable->wednesday_start_Time   = $sDays['wednesday_startTime']  ;
                 $sTimingTable->wednesday_end_Time  =  $sDays['wednesday_endTime']  ;
                 $sTimingTable->thursday_start_Time   = $sDays['thursday_startTime']  ;
                 $sTimingTable->thursday_end_Time  =  $sDays['thursday_endTime']  ;
                 $sTimingTable->friday_start_Time   = $sDays['friday_startTime']  ;
                 $sTimingTable->friday_end_Time  =  $sDays['friday_endTime']  ;
                 $sTimingTable->saturday_start_Time   = $sDays['saturday_startTime']  ;
                 $sTimingTable->saturday_end_Time  =  $sDays['saturday_endTime']  ;
                 $sTimingTable->sunday_start_Time  =  $sDays['sunday_startTime']  ;
                 $sTimingTable->sunday_end_Time  =  $sDays['sunday_endTime']  ;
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
            echo $e->getMessage();die;
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
        
     }
    }

}