<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewManageController extends Controller
{
    public function openNewReviewPage(){

        return view('create_reviews') ;
    }


    public function viewReviewListPage(){

        return view('view_all_reviews') ;
    }

    public function fetchReviewForAllRestaurant(Request $req){


            try{
                //! get the filters here
                $sFilterRest = isset($req->filterrestid) ? (int)$req->filterrestid : 0   ;
                $sFilterCat = isset($req->filtercatId) ? (int)$req->filtercatId : 0   ;

                $sGetAllReviews = DB::table('restaurantreview as rev')
                    ->leftJoin('restaurants as rest' , 'rest.id' ,'=' ,'rev.restaurantid')->select('rev.*' ,'rev.createdon' , 'rest.name as restName')->orderBy('rev.createdon' ,'desc');
                    // ->leftJoin('restaurants as rest' , 'rest.id' ,'=' ,'rev.restaurantid') ;
                            

                    //! apply the filter here
                    if($sFilterRest && $sFilterRest > 0 ){
                        $sGetAllReviews->where('rest.id' , $sFilterRest) ;
                    }   

                    //! apply the filter here
                    if($sFilterCat && $sFilterCat > 0 ){
                        $sGetAllReviews->whereRaw("FIND_IN_SET(?, rest.categoryid)", [$sFilterCat]);
                    }   
    

                    $sResult = $sGetAllReviews->get() ;
                    
                    if($sResult){
                        return response()->json(['status' => true  ,'data' => $sResult]) ;
                    }else{
                        return response()->json(['status' => false ,  'msg' => config('workflow.E1')]) ;
                    }

            }catch(Exception $e){
                // session(['msg' => config('workflow.E2')]) ;
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,  'msg' => config('workflow.E2') ]) ;
                    
        }
    }


    //! freeze and unfreeeze
    public function freezeUnfreezeFunctioanlity(Request $req){
        try{
            $sReviewId = $req->id ;

            $sFrezeType = $req->freezeType ;

            $sResult = false ;

            $sRevModel  = DB::table('restaurantreview')->where('id', $sReviewId) ;

            if($sFrezeType === 'freeze'){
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

    //! register the restaurant  data 
    public function registerRestaurantReview(Request $req){

            try{

                // dd($req->all()) ;

                $sReview = DB::table('restaurantreview')->insert([
                    'userid' => '0' ,
                    'userName' => $req->userName ,
                    'restaurantid' => $req->rest_id ,
                    'rating'  =>  number_format((float)$req->rating2 , 1, '.', '') , 
                    'comments' => $req->comments ,
                    'createdon' => now() , 
                    'parentuserid' => session('customer_id') ,

                ]);
                    if( $sReview){
                        session(['status'=> true , 'msg' => config('workflow.S1')]) ;
                        return redirect()->back() ;
                    }else{
                        session(['status'=> false ,'msg' => config('workflow.E1')]) ;
                        return redirect()->back() ;
                    }
                                

                }catch(Exception $e){
                    session(['status'=> false ,'msg' => config('workflow.E2')]) ;
                    ErrorLogger::logError($e->getMessage());
                    return redirect()->back() ;
                        
            }

    }


}
