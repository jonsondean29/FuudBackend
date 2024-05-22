<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\AdsManagementModel;
use App\Models\RestaurantManagementModel;
use App\Models\RestaurantUserModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdsManagementController extends Controller
{
    
    public function openCreateAdsManagerPage(){

        return view('ads.create_ads_manager') ;
    }



    public function registerNewCreatedAds(Request $req){

        try{
            // dd($req->all()) ;

            $sGetTitle = $req->ad_title ;
            $sGetDescription = $req->ad_description ? $req->ad_description : "N/A" ;
            $sGetView = $req->ad_view ;
            $sGetType = $req->ad_type ;
            $sGetTargetUrl = $req->target_url ;
            $sGetPlacement =  $sGetView == 'banner' ? "" : $req->adsposition ;
            $startDate = $req->startedon ;
            $endDate = $req->endon ;

            $sGetSelector = '' ;


            $sAdsContainer = config('adsmanager') ;
            
           if($sGetView != 'banner' ){
                    foreach ($sAdsContainer as   $key => $value) {
                        if($sGetPlacement === $key ){
                            $sGetSelector = $value ;
                        }
                    }
            }

            $sAdModel = new AdsManagementModel() ;

            $sAdModel->restroid =     $req->restroid  ;
            $sAdModel->ad_title =     $sGetTitle  ;
            $sAdModel->ad_description =   $sGetDescription ;
            $sAdModel->ad_view =     $sGetView   ;
            $sAdModel->ad_type = $sGetView == 'banner' ? "imageType" : 'textType' ;
            $sAdModel->target_url = $sGetTargetUrl  ;
            $sAdModel->adsposition  = $sGetPlacement  ;
            $sAdModel->ad_placement_selector =  $sGetSelector ;

            $sAdModel->startedon =  date('Y-m-d' , strtotime($startDate)) ;
            $sAdModel->endon =    date('Y-m-d' , strtotime($endDate)) ;;

            $sAdModel->createdon  =  now() ;
            $sAdModel->isactive =  1 ;


            if ($req->file('ad_image')) {
                // dd("sdfd ") ;
                $imageName = time()."_".$req->file('ad_image')->getClientOriginalName() ;
                
                $sUploaded = $req->ad_image->move(base_path('assets/ads'), $imageName);
               
                
                if($sUploaded){
                    $sAdModel->ad_image = $imageName;
                }
            }else{
                $sAdModel->ad_image = '' ;
            }
            
            $sAdModel->added_by =  session('customer_id') ;
            
            //! save the form data
            $sResult = $sAdModel->save() ;



            if($sResult){

                return response()->json(['status' => true   ]) ;
            }else{
                return response()->json(['status' => false  ,'msg' => config('workflow.E1') ]) ;
            }

                    
        }catch(Exception $e){
      
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false  ,'msg' => config('workflow.E2') ]) ;

        }

    }


    //! vie page functioanlty here 

    public function openNewNotification(){
            try{

                return view('ads.view_all_ads' ) ;
            
            }catch(Exception $e){
      
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false  ,'msg' => config('workflow.E2') ]) ;

            }

    }

    public function fetchAllAdsData(){
        try{

            $sGetAds = AdsManagementModel::all() ;

            return response()->json(['data' => $sGetAds]) ;
        
        }catch(Exception $e){
  
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false  ,'msg' => config('workflow.E2') ]) ;

        }
    }


    public function removeAdsData(Request $req){

            try{

                $sResult =  AdsManagementModel::where('id' , $req->id)->delete() ;
                    
                if($sResult){

                    return response()->json(['status' => true ,'is_deleted' => true  ]) ;
                }else{
                    return response()->json(['status' => false  ,'msg' => config('workflow.E1') ]) ;
                }

            }catch(Exception $e){
      
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false  ,'msg' => config('workflow.E2') ]) ;

            }

    }

    public function updateAdpageOpen(Request $req){
        try{

            $sId = $req->query('adId') ;

            if(!$sId){
                return redirect()->route('customer.admin_panel') ;
            }

            $sAdModel =  AdsManagementModel::leftJoin('restaurants as rest', function($join) {
                            $join->whereRaw('FIND_IN_SET(rest.id, restroads.restroid)');
                        })
                        ->select(
                            'restroads.id',
                            'restroads.restroid',
                            'restroads.ad_title',
                            'restroads.ad_description',
                            'restroads.ad_view',
                            'restroads.ad_image' ,
                            'restroads.adsposition' ,
                            'restroads.ad_type' ,
                            'restroads.startedon' ,
                            'restroads.endon' ,
                            DB::raw('GROUP_CONCAT(rest.name ORDER BY rest.name ASC) as restNames')
                        )
                        ->where('restroads.id', $sId)
                        ->groupBy(
                            'restroads.id',
                            'restroads.ad_title',
                            'restroads.restroid',
                            'restroads.ad_view',
                            'restroads.ad_description' ,
                            'restroads.ad_image' ,
                            'restroads.ad_description' , 
                            'restroads.adsposition' ,
                            'restroads.ad_type' ,
                            'restroads.startedon' ,
                            'restroads.endon' ,
                        )
                        ->get();
            
            

                    // dd($sAdModel) ;



            return view('ads.update_selected_ad' , ['data' => $sAdModel ]) ;
            
        }catch(Exception $e){
            echo $e->getMessage();die;
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false  ,'msg' => config('workflow.E2') ]) ;

        }

    }



    public function modifyAdsData(Request $req){
            try{
                $sAdID = $req->ad_id ;


                $sAdModel =  AdsManagementModel::where('id' , $sAdID)->first() ;
            
                $sGetTitle = $req->ad_title ;
                $sGetDescription = $req->ad_description ? $req->ad_description : "N/A" ;
                $sGetView = $req->ad_view ;
                $sGetType = $req->ad_type ;
                $sGetTargetUrl = $req->target_url ;
                $sGetPlacement =  $sGetView == 'banner' ? "" : $req->adsposition ;
                $startDate = $req->startedon ;
                $endDate = $req->endon ;
                $sRestroIds = implode(',' ,$req->restroid )  ;
                
    
                $sGetSelector = '' ;
    
    
                $sAdsContainer = config('adsmanager') ;
                
               if($sGetView != 'banner' ){
                        foreach ($sAdsContainer as   $key => $value) {
                            if($sGetPlacement === $key ){
                                $sGetSelector = $value ;
                            }
                        }
                }
    
                $sAdModel->restroid =     $sRestroIds   ;
                $sAdModel->ad_title =     $sGetTitle  ;
                $sAdModel->ad_description =   $sGetDescription ;
                $sAdModel->ad_view =     $sGetView   ;

                $sGetTypeMain =  $sGetView == 'banner'  ? "imageType" : $sGetType ;

                $sAdModel->ad_type = $sGetTypeMain ;
                $sAdModel->target_url = $sGetTargetUrl  ;
                $sAdModel->adsposition  = $sGetPlacement  ;
                $sAdModel->ad_placement_selector =  $sGetSelector ;

                $sAdModel->startedon =  date('Y-m-d' , strtotime($startDate)) ;
                $sAdModel->endon =    date('Y-m-d' , strtotime($endDate)) ;;
    
                $sAdModel->createdon  =  now() ;
                $sAdModel->isactive =  1 ;
    
                if($sGetTypeMain != 'textType'){
                    if ($req->file('ad_image')) {
                        // dd("sdfd ") ;
                        $imageName = time()."_".$req->file('ad_image')->getClientOriginalName() ;
                        
                        $sUploaded = $req->ad_image->move(base_path('assets/ads'), $imageName);
                    
                        
                        if($sUploaded){
                            $sAdModel->ad_image = $imageName;
                        }
                    }
                }else{
                    $sAdModel->ad_image = '' ;
                }
                    
                $sAdModel->added_by =  session('customer_id') ;
                
                //! save the form data
                $sResult = $sAdModel->update() ;

                if($sResult){
                    session(['msg' => config('workflow.S2')]) ;
                    return redirect()->back() ;

                }else{
                    session(['msg' => config('workflow.E1')]) ;
                    return redirect()->back() ;

                }
    
    


            }catch(Exception $e){
      
                ErrorLogger::logError($e->getMessage());
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;

            }
    }


        //! disblaed enabled fucntioanlity
        public function enbalDisabledAds(Request $req){
            try{
                $sReviewId = $req->id ;
    
                $sDisabled = $req->disableType ;
    
                $sResult = false ;
    
                $sRevModel  = DB::table('restroads')->where('id', $sReviewId) ;


                if($sDisabled === 'play'){
                  $sResult =   $sRevModel->update([
                        'is_disabled' => '1'
                    ]) ;
                }else{
                    $sResult =  $sRevModel->update([
                        'is_disabled' => '0'
                    ]) ;
                }
                
                        
                if($sResult){
                    return response()->json(['status' => true ]) ;
                }else{
                    return response()->json(['status' => false ,  'msg' => config('workflow.E1')]) ;
                }
    
                }catch(Exception $e){
                    echo  $e->getMessage();die;
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,  'msg' => config('workflow.E2') ]) ;
                        
                }
        }


        public function getAllMappedRestuarants(Request $req){
            

            try{

                $sAdModel =  AdsManagementModel::where('id' , $req->id)->select('restroid')->first() ;

                $sRestroids =  explode(',' ,  $sAdModel->restroid) ;
  

                $sRestaurasnts = RestaurantManagementModel::whereIn('id' , $sRestroids)->select('id','name')->get() ;


                if($sRestaurasnts){
                    return response()->json(['status' => true   , 'data' => $sRestaurasnts ]) ;
                }else{
                    return response()->json(['status' => false ,  'msg' => config('workflow.E1')]) ;
                }
             
            }catch(Exception $e){
                echo  $e->getMessage();die;
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,  'msg' => config('workflow.E2') ]) ;
                    
            }

        }
}
