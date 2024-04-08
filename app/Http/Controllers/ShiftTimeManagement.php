<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\ShiftScheduleModel;
use App\Models\ShiftTimingModel;
use Exception;
use Illuminate\Http\Request;

class ShiftTimeManagement extends Controller
{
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

        
    

}