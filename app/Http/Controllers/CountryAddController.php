<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
                $sConstructImgPath = '' ;

                if($req->file('flagimg')){
                    $sImgName =  time()."_".$req->file('flagimg')->getClientOriginalName() ;
                    
							    //! store the image to other locations
								$disk = 'flag';
								$directory = '';
								$uploadedFile = $req->file('flagimg');

							$sUploaded = 	Storage::disk($disk)->putFileAs($directory, $uploadedFile, $sImgName);								
							$sConstructImgPath = 'resources/flag/' . $sImgName ;
                }

                $sCountry = DB::table('countries')
                            ->insert([
                                'country_name' =>  $sCountryName ,
                                'short_name'  => $req->shortName ,
                                'flagimg'  => $sConstructImgPath ,
                                'added_by'  => session('customer_id') ,
                                'created_at' => Carbon::now() ,
                                'updated_at' => Carbon::now() ,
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
            $sCatName = $req->countryName ;
            $sConstructImgPath = '' ;

            if($req->file('flagimg')){
                $sImgName =  time()."_".$req->file('flagimg')->getClientOriginalName() ;
                
                            //! store the image to other locations
                            $disk = 'flag';
                            $directory = '';
                            $uploadedFile = $req->file('flagimg');

                        $sUploaded = 	Storage::disk($disk)->putFileAs($directory, $uploadedFile, $sImgName);								
                        $sConstructImgPath = 'resources/flag/' . $sImgName ;
            }

                    // Build the update array
                        $updateData = [
                            'country_name' => $sCatName ,
                            'short_name' => $req->shortName,
                            'added_by'  => session('customer_id') ,
                            'created_at' => Carbon::now() ,
                            'updated_at' => Carbon::now() ,
                            'added_by' => session('customer_id') ,
                        ];

                        // Conditionally add 'flagimg' to update data if $sConstructImgPath is not empty
                        if (!empty($sConstructImgPath) && $sConstructImgPath != '') {
                            $updateData['flagimg'] = $sConstructImgPath;
                        }


            $sCat  = DB::table('countries')->where('id',$sCatId)
                    ->update($updateData) ;


            if($sCat){
                return response()->json(['status' => true  ]) ;
            }else{
                return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
            }

        }catch(Exception $e){
            echo $e->getMessage();die;
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
           }
    }


    //! fetch owners country
    public function fetchSelectedOwnerCountry(Request $req){
        try{

            // dd($req->all()) ;
            $sParentId = isset($req->parentId) ?  (int)$req->parentId :  0 ;

            // dd($sParentId) ;    

            $sGetCountrySelected = DB::table('fuud_customer_details as users')
                                    ->leftJoin('countries as cnt' , 'cnt.id' , 'users.cust_country_id')
                                    ->select('cnt.*') ;
                                    


            if(session('customer_type') === 1){
                        if($sParentId > 0){
                            $sGetCountrySelected->where('cust_id' , $sParentId ) ;
                    }

            }

            
            if(session('customer_type') === 2){
                   
                $sGetCountrySelected->where('cust_id' , session('customer_id') ) ;
                

            }

            $sResult = $sGetCountrySelected->get() ;


             if($sResult){
                 return response()->json(['status' => true ,'data' => $sResult ]) ;

             }else{
                 return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
             }
                    

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
           }

    }

    //! get country id
    

}
