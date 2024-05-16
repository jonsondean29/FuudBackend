<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\AdsManagementModel;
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

            $sGetTitle = $req->ad_title ;
            $sGetDescription = $req->ad_description ? $req->ad_description : "N/A" ;
            $sGetView = $req->ad_view ;
            $sGetType = $req->ad_type ;
            $sGetTargetUrl = $req->target_url ;
            $sGetPlacement =  $sGetView == 'banner' ? "" : $req->ad_placement ;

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
            $sAdModel->ad_title =     $sGetTitle  ;
            $sAdModel->ad_description =   $sGetDescription ;
            $sAdModel->ad_view =     $sGetView   ;
            $sAdModel->ad_type = $sGetView == 'banner' ? "imageType" : 'textType' ;
            $sAdModel->target_url = $sGetTargetUrl  ;
            $sAdModel->ad_placement  = $sGetPlacement  ;
            $sAdModel->ad_placement_selector =  $sGetSelector ;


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

        $sId = $req->query('adId') ;
        $sAdModel =  AdsManagementModel::where('id' , $sId)->get() ;

        return view('ads.update_selected_ad' , ['data' => $sAdModel ]) ;

    }



    public function modifyAdsData(Request $req){
            try{
                $sAdID = $req->ad_id ;

                // dd($req->all()) ;
                $sAdModel =  AdsManagementModel::where('id' , $sAdID)->first() ;

                $sGetTitle = $req->ad_title ;
                $sGetDescription = $req->ad_description ? $req->ad_description : "N/A" ;
                $sGetView = $req->ad_view ;
                $sGetType = $req->ad_type ;
                $sGetTargetUrl = $req->target_url ;
                $sGetPlacement =  $sGetView == 'banner' ? "" : $req->ad_placement ;
                // $sGetImage = $req->ad_image ;
                $sGetSelector = '' ;
    
    
                $sAdsContainer = config('adsmanager') ;
                
               if($sGetView != 'banner' ){
                        foreach ($sAdsContainer as   $key => $value) {
                            if($sGetPlacement === $key ){
                                $sGetSelector = $value ;
                            }
                        }
                }
    

                $sAdModel->ad_title =     $sGetTitle  ;
                $sAdModel->ad_description =   $sGetDescription ;
                $sAdModel->ad_view =     $sGetView   ;

                $sGetTypeMain =  $sGetView == 'banner'  ? "imageType" : $sGetType ;
                // dd($sGetType) ;
                $sAdModel->ad_type = $sGetTypeMain ;
                $sAdModel->target_url = $sGetTargetUrl  ;
                $sAdModel->ad_placement  = $sGetPlacement  ;
                $sAdModel->ad_placement_selector =  $sGetSelector ;
    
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
    
                $sRevModel  = DB::table('smart_ads')->where('id', $sReviewId) ;
    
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
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,  'msg' => config('workflow.E2') ]) ;
                        
                }
        }
}
