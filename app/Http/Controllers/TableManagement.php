<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\BookingLogsModel;
use App\Models\TableManagementModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableManagement extends Controller
{
    public function addRestaurantTables(Request $req){

        try{
            $sRestId = isset($req->restId) ? $req->restId :  0 ;

            return view('add_tables' , ['restId' =>  $sRestId ]) ;

        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'table' => $e->getMessage()]) ;
             
     }

        
    }


    
    //! register the table data here 
    public function registerTableData(Request $req){

        //* append required data in request

        try{
                $sDeleted =  '1' ;
            //   dd($req->all());
                
                $req->merge(['added_by' => session('customer_id')]);
                $req->merge(['deleted' => $sDeleted ]);


                //! store table data here 
                $sTab = new TableManagementModel() ;
                $sId = $sTab::create($req->all()) ;
                

                if($sId){

                    $sBokLog  =  BookingLogsModel::where('rest_id' ,  $req->rest_id )->first()  ;
                    
                    if($sBokLog){
                        $maxCover = (int)$req->max_cover;

                        $sBokLog->total_seats += $maxCover;

                        $sBokLog->avail_seats = $sBokLog->total_seats - $sBokLog->busy_seats;
                        $sBokLog->added_by =    session('customer_id') !== null ?  session('customer_id') : 0 ;
                        $sBokLog->updated_by =  session('customer_id') !== null ?  session('customer_id') : 0 ;
                        $sBokLog->updated_ip =   $req->ip()  ;
                        $sBokLog->Save() ;

                    }
                    //! if table create then add the occupied status
                         session(['msg' => config('workflow.S1')]) ;
                         return redirect()->back() ;
         
                }
                
                else{
                    session(['msg' => config('workflow.E1')]) ;
                    return redirect()->back() ;
                }
        
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;

        }
        
    }

    public function autoGenerateTabUniqueId(){
        
           
        //! Get the last ID from the table data
        $lastId = TableManagementModel::max('id') ?? 0; 

        //! Generate the unique number
        $prefix =  strtoupper(substr(session('customer_name'), 0, 3)) ."-" ;
        $firstThreeLetters = 'TAB-'; 
        $sTabUniqueId = $prefix . $firstThreeLetters . ($lastId + 1);

        
        return $sTabUniqueId ;
        
    }


    //! view Table List
    public function viewTableList(Request $req){

        $restId  =  isset($req->restId) ?  $req->restId:  0 ;

        return view('view_table_list' , ['restId' => $restId ]) ;
    }

    //! fetch the table list
    public function fetchTableList(Request $req){
        
        try{
            $sTab = '' ;

            $sRestId = isset($req->restId)  ? (int)$req->restId :  0 ;

            if(session('parent_id') !== null && session('parent_id')){
                $sTab = DB::table('restaurant_tables as tab')
                ->leftJoin('restaurants as res', 'tab.rest_id', '=', 'res.id') 
                // ->leftJoin('restaurant_tables_occupied_status as otb', 'otb.table_id', '=', 'tab.id') 
                ->leftJoin('fuud_restaurant_users as users', function($join) {
                    $join->on(DB::raw("FIND_IN_SET(res.id, users.user_rest_mapping)"), '>', DB::raw("0"));
                }) ;
                // ->where(function($query) {
                //     $query->where('tab.added_by', session('customer_id'))
                //         ->orWhere('tab.added_by', session('parent_id'));
                // })
                if($sRestId > 0) {
                    $sTab->where('tab.rest_id', $sRestId ) ;
                }

                $sResult =  $sTab
                    ->where('res.added_by', session('parent_id')) 
                    ->where('tab.deleted', '=', '1')
                    ->where('users.id' , session('customer_id'))
                    ->whereNotNull('users.user_rest_mapping') 
                    ->select('tab.*', 'res.name as restauratn_name',  'users.*')
                    ->distinct()
                    ->get();

                return $sResult ;
            

        }else {

          
                $sTab = DB::table('restaurant_tables as tab')
                ->leftJoin('restaurants as res' ,'tab.rest_id' ,'=' , 'res.id')  ;
                // ->leftJoin('restaurant_tables_occupied_status as otb' ,'otb.table_id' ,'=' , 'tab.id')  ;

                if(session('customer_type') == 2){
                    $sTab->where('res.added_by', session('customer_id')) ;
                }

                if($sRestId > 0) {
                    $sTab->where('tab.rest_id', $sRestId ) ;
                }


            //   $s  $sTab->where(function($query) {
            //                         $query->where('tab.added_by', session('customer_id'))
            //                         ->orWhere('tab.added_by', session('parent_id'));
            //                 })
               $sResult =  $sTab->where('tab.deleted', '=', '1')
                ->select('tab.*', 'res.name as restauratn_name' )
                ->get();
             
        }

        return $sResult ; 

      }catch(Exception $e){
       
        session(['msg' => config('workflow.E2')]) ;
        ErrorLogger::logError($e->getMessage());
        return redirect()->back() ;

        }
    }


    //! remove table data 
    public function removeTableList(Request $req){

        try{
              $sTab =  TableManagementModel::find($req->id)->delete() ;
            //   $sTab->deleted = '0' ;
            //   $sdeleted = $sTab->update() ;

              if($sTab){
               
                    return response()->json(['is_deleted' => true]) ;
                }else{
                    session(['msg' => config('workflow.E1')]) ;
                    return redirect()->back() ;
                }
             
        } catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
    
        }
        
        
    }

    public function updateTable(Request $req){

        try{
        $sTabId = $req->query('tabId');

        if($sTabId == null && !$sTabId ){
                return redirect()->route('customer.admin_panel') ;
        }
        
        $sTab = TableManagementModel::where('restaurant_tables.id',$sTabId)
        ->leftJoin('restaurants as res', 'restaurant_tables.rest_id', '=', 'res.id')
        // ->where('restaurant_tables.added_by' , session('customer_id'))
        ->select('restaurant_tables.*', 'res.name as restaurant_name')
        ->get();
        
        

        return view('update_tables' ,['formData' => $sTab]) ;
     } catch(Exception $e){
        session(['msg' => config('workflow.E1')]) ;
        ErrorLogger::logError($e->getMessage());
        return redirect()->back() ;

    }
    }

    //! modify the table data
    public function modileTableData(Request $req)
    {

          try{
             $sDeleted =  1 ;
        
             $req->merge(['added_by' => session('customer_id')]);
             $req->merge(['deleted' => $sDeleted ]);
        
            //  dd($req->all());
             // Fetch the record you want to update
             $table = TableManagementModel::findOrFail($req->id);

             // Update the record with new values from the request
             $sResult = $table->update($req->all());

            //  dd(  $sResult);

             if( $sResult ){
                session(['msg' => config('workflow.S2')]) ;
                return redirect()->back() ;
             }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
             }
            } catch(Exception $e){
                // echo $e->getMessage();die;
                session(['msg' => config('workflow.E1')]) ;
                ErrorLogger::logError($e->getMessage());
                return redirect()->back() ;
        
            }
    }


    //! fetch fetchAvailableTableForBooking

    public function fetchAvailableTableForBooking(Request $req){
        $sRestId =  $req->rest_id ;

        $sDateSelected    =  $req->selectedDate ? date('Y-m-d', strtotime($req->selectedDate)) : date('Y-m-d') ;
        $sDayName    =  $req->dayName ;
       
        $sFetchAll = $req->fetch_all ;

        $sTotalAvailableSeats = 0 ;
        $sGetBusySeats = 0 ; 

        
        
        try{
            $sGetAvalTable = DB::table('restaurant_tables as resTab')
                            ->where('rest_id' ,  $sRestId )->sum('max_cover') ;
            
                $sGetBookingsLogs = BookingLogsModel::where('rest_id' ,$sRestId)->where('book_date' , $sDateSelected)
                    ->select('busy_seats' , 'avail_seats')->first() ;


                
                if($sGetBookingsLogs){
                    $sTotalAvailableSeats = $sGetBookingsLogs->avail_seats ;
                    $sGetBusySeats = $sGetBookingsLogs->busy_seats ;
                    
                }else{
                    $sTotalAvailableSeats = (int)$sGetAvalTable ;
                }
                
                    if(  $sTotalAvailableSeats < 0){
                        $sTotalAvailableSeats = 0 ;
                    }
                    if($sGetAvalTable){
                        return response()->json(['status' => true , 'availTable' => $sTotalAvailableSeats ,'busy_seats' => $sGetBusySeats ]) ;
                    }
                    
                    else return response()->json(['status' => false , 'table' => 0 ]) ;
                    
        }catch(Exception $e){
               // session(['msg' => config('workflow.E2')]) ;
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,  'table' => $e->getMessage()]) ;
                
        }
        
    }


    //! table spaces
    public function openTableSpaceManagement(Request $req){
        try{

            return view('table_space_manage') ;

        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'table' => $e->getMessage()]) ;
             
     }
    }


    public function updateRestBusySeats(Request $req){
        try{

            $sRestId= $req->rest_id ;
            $sChosenDate = $req->choosenDate   ?  date('Y-m-d', strtotime($req->choosenDate))  : date('Y-m-d') ;
            $sFreeCount = (int)$req->freeSpaceCount ;

            $sGetBookingsLogs = BookingLogsModel::where('rest_id' ,$sRestId)->where('book_date' , $sChosenDate)->first() ;


            if($sGetBookingsLogs){
                   
                    $sTotalSeats = $sGetBookingsLogs->total_seats ;

                    $sBusySeats = $sGetBookingsLogs->busy_seats ;
                    $sAvailSeats = $sGetBookingsLogs->avail_seats ;

                    if($sFreeCount > (int)$sTotalSeats){
                        return response()->json(['status' => false ,  'msg' => 'Free up count more than total seats']) ;
                    }

                    if($sBusySeats < 1 ){
                        return response()->json(['status' => false ,  'msg' => 'No Busy Seats Found !!']) ;
                    }

                    
                    $sBusySeatsCount =  $sGetBookingsLogs->busy_seats -   $sFreeCount ;
                    $sAvailSeatsCount =  $sGetBookingsLogs->avail_seats +   $sFreeCount ;

                    // Ensure availSeats does not go below 0
                    $sAvailSeatsCountCheck  = max(0, $sAvailSeatsCount);

                    
                    $sGetBookingsLogs->busy_seats =  $sBusySeatsCount ;
                    $sGetBookingsLogs->avail_seats =  $sAvailSeatsCountCheck ;

                    $sResult = $sGetBookingsLogs->save() ;

                    if($sResult){
                        $sTab = TableManagementModel::where('id'  , $req->tableId )->first() ;

                        $sFreeSpaceForTable = (int)$sTab->max_cover - (int)$sFreeCount  ;


                        $sGetFreedTableCounts = DB::table('restaurant_tables_occupied_status')
                                                ->where('table_id' , $req->tableId)->first() ;

                        if (!is_null($sGetFreedTableCounts)) {
                            if((int)$sGetFreedTableCounts->free_space === (int)$sTab->max_cover){   
                                return response()->json(['status' => false ,  'msg' => "No Seats Left To be freed for the table..." ]) ;
                            }
                        }

                        $sAddTableOccupy = DB::table('restaurant_tables_occupied_status')
                                                ->insert(
                                                    [
                                                        'rest_id' => $sRestId ,
                                                        'table_id' => $req->tableId ,
                                                        'free_space'  => $sFreeSpaceForTable ,
                                                        'total_space'  => (int)$sTab->max_cover ,
                                                        'is_occupied' => '0' ,
                                                        'added_by'  => session('customer_id') ,
                                                        'deleted' => '0'
                                                    ]
                                                ) ;


                            if($sAddTableOccupy){
                                return response()->json(['status' => true ,  'msg' => "Seats Freed Successful..." ]) ;
                            }else{
                                return response()->json(['status' => false ,  'msg' => config('workflow.E5')]) ;
                            }

                        
                    }else{
                        return response()->json(['status' => false ,  'msg' => config('workflow.E5')]) ;
                    }
                    

            }else{
                return response()->json(['status' => true ,  'msg' => 'No Seats Available to be Freed !!']) ;
                
            }

            

        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'msg' => config('workflow.E5')]) ;
             
     }

    }
}