<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\TableManagementModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableManagement extends Controller
{
    public function addRestaurantTables(){
        return view('add_tables') ;
    }


    
    //! register the table data here 
    public function registerTableData(Request $req){

        //* append required data in request

        try{
        $sDeleted =  1 ;
        
        $req->merge(['added_by' => session('customer_id')]);
        $req->merge(['deleted' => $sDeleted ]);
  

  
        //! store table data here 
        $sTab = new TableManagementModel() ;
        $sId = $sTab::create($req->all()) ;

        if($sId){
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
    public function viewTableList(){
        return view('view_table_list') ;
    }

    //! fetch the table list
    public function fetchTableList(){
        
        try{
         $sTab = DB::table('restaurant_tables as tab')->leftJoin('restaurants as res' ,'tab.rest_id' ,'=' , 'res.id') 
             ->where('tab.added_by', '=', session('customer_id'))
             ->where('tab.deleted', '=', '1')
             ->select('tab.*', 'res.name as restauratn_name')
             ->get();

        return $sTab ; 

      }catch(Exception $e){
       
        session(['msg' => config('workflow.E2')]) ;
        ErrorLogger::logError($e->getMessage());
        return redirect()->back() ;

        }
    }


    //! remove table data 
    public function removeTableList(Request $req){

        try{
              $sTab =  TableManagementModel::find($req->id) ;
              $sTab->deleted = '0' ;
              $sdeleted = $sTab->update() ;

              if($sdeleted){
                session(['msg' => config('workflow.S1')]) ;
                    return response()->json(['is_deleted' => $sdeleted  ]) ;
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
        
        $sTab = TableManagementModel::where('restaurant_tables.id',$sTabId)
        ->leftJoin('restaurants as res', 'restaurant_tables.rest_id', '=', 'res.id')
        ->where('restaurant_tables.added_by' , session('customer_id'))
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
        
        
             // Fetch the record you want to update
             $table = TableManagementModel::findOrFail($req->id);

             // Update the record with new values from the request
             $sResult = $table->update($req->all());

             if( $sResult ){
                session(['msg' => config('workflow.S2')]) ;
                return redirect()->back() ;
             }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
             }
            } catch(Exception $e){
                session(['msg' => config('workflow.E1')]) ;
                ErrorLogger::logError($e->getMessage());
                return redirect()->back() ;
        
            }
    }



}