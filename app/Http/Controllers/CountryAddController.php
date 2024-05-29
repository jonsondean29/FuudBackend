<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryAddController extends Controller
{
    protected $CountTable = 'countries' ;


    public function openCountryManager(){
        try{

            return view('country_manager') ;
            
        }catch(Exception $e){

            ErrorLogger::logError($e->getMessage());
            return response()->json(['status'=> false  ,'msg' =>  config('workflow.E2') ]) ;
            
        }

    }

    //! add the coutnry

    public function addCountryNames(Request $req){


            try{

                $sCountryName = $req->countryName ;

                $sCountry = DB::table('countries')
                            ->insert([
                                'country_name' =>  $sCountryName ,
                                'added_by'  => session('customer_id') ,
                            ]) ;

                if($sCountry){

                    return response()->json(['status' => true ]) ;
                }else{
                    return response()->json(['status' => false  ,'msg' => config('workflow.E1')]) ;
                }

            

            }catch(Exception $e){

                ErrorLogger::logError($e->getMessage());
                return response()->json(['status'=> false  ,'msg' =>  config('workflow.E2') ]) ;
                
            }
    }



    public function checkDuplicateCountry(Request $req){
        try{
            $sCntName =  $req->cntName ;
            $sCntName  = strtolower($sCntName) ;

            $sCatId = isset($req->catid) ? (int)$req->catid : 0;

            $sCategory = DB::table('countries')->where(DB::raw('LOWER(country_name)'), $sCntName)
                             ;


            if ($sCatId > 0) {
                // dd($sCatId) ;
                 $sCategory->where('id', '<>', $sCatId);
                            
               
            }

            $sResult = $sCategory->first();


            if(!is_null($sResult)){
                return response()->json(['status' => true ,'is_duplicate' => true ]) ;

            }else{
                return response()->json(['status' => true ,'is_duplicate' => false ]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
           }        
    
        }


        //! fetch the country list

        public function fetchCountryList(Request $req){
            try{    

                $sCatid = isset($req->cId) ? (int)$req->cId : 0  ;

                $sGet = DB::table('countries') ;

                if($sCatid > 0){
                    $sGet->where('id' , $sCatid ) ;
                }

                $sResult = $sGet->get() ; 

                if($sGet){
                    return response()->json(['status' => true ,'data' => $sResult ]) ;
    
                }else{
                    return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                }

            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
            }        
        

        }

        //! remove


        public function removeCountryList(Request $req){
            try{

                $sId = $req->cId ;

                if($sId){
                    $sResult = DB::table('countries')->where('id' ,$sId )->delete() ;

                    if($sResult){
                        return response()->json(['status' => true  ]) ;
        
                    }else{
                        return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                    }
                    
                }


            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
            }        

        }


        
    //! update category data
    public function modifyCountryData(Request $req){
        try{
            $sCatId = $req->id ;
            $sCatName = $req->name ;


            $sCat  = DB::table('countries')->where('id',$sCatId)
                    ->update([
                        'country_name' => $sCatName ,
                        'added_by' => session('customer_id') ,
                        
                    ]) ;
            

            if($sCat){
                return response()->json(['status' => true  ]) ;
            }else{
                return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
           }
    }

}
