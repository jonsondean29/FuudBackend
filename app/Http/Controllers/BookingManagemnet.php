<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\BookingManagemnetModel;
use App\Models\RegistrationUserModel;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingManagemnet extends Controller
{

    protected $sBookingTable = 'fuud_booking_management' ;
    protected $sRegistereduser = 'fuud_registered_users' ;
    
    public function openCustomerBookingForm(){
        return view('add_booking') ;
    }

    public function addUserBookingForm(Request $req){

        $sType = $req->query('type') ;
        $sTypeParam = 0 ;

        
        if($sType == 'registered'){
            $sEmail = urldecode($req->query('email')) ;
            
           $sUser =  RegistrationUserModel::where('reg_user_email', $sEmail)->first(); ;


           $sTypeParam = 2 ;

           return view('user_booking' ,['type' =>  $sTypeParam , 'userdata' =>  $sUser]) ;
        }

        if($sType === 'guest') {
            $sTypeParam = 1 ;
        }
        return view('user_booking' ,['type' =>  $sTypeParam ,'userdata' => []]) ;
    }

    //! add booking for registered User

    // public function openRegisteredUserPage(Request $req){

        
    //     if($sType == 'registered'){
    //         $sEmail = $req->query('email') ;
            
    //        $sUser =  RegistrationUserModel::where('reg_user_email', $sEmail)->get() ;
    //        dd( $sUser) ;
    //        view('user_booking' ,['type' =>  $sTypeParam , 'data' =>  $sUser]) ;
    //     }
    // }
    
    //! book table as a guest user
    public function bookTableUserGuests(Request $req){


        try{
            // 'reg_user_fname' ,'reg_user_lname' , 'reg_user_email' ,'reg_user_phone' ,'no_of_guests' , 'rest_id' , 'added_by' ,'deleted'] ;
            //! add the user details here
            $sRegUser = new RegistrationUserModel() ;
            $sRegUser->reg_user_fname = $req->guest_fname ;
            $sRegUser->reg_user_lname = $req->guest_lname ;
            $sRegUser->reg_user_email = $req->guest_email ;
            $sRegUser->reg_user_phone = $req->guest_phone ;
            $sRegUser->no_of_guests = (int)$req->no_of_guests ;
            $sRegUser->rest_id = (int)$req->rest_id ;
            $sRegUser->added_by = session('customer_id') ;

            $sUserId = $sRegUser->save() ;
            

            if($sRegUser->reg_user_id){

                $sBook = new BookingManagemnetModel() ;
                $sBook->user_id = $sRegUser->reg_user_id ;
                $sBook->time_slot = $req->time_slot ;
                $sBook->bussiness_hour_day = $req->bussiness_hour_day ;
                $sBook->bussiness_hour_time = $req->bussiness_hour_time ;
                $sBook->added_by = session('customer_id') ;
                $sBook->deleted = '0' ;
                
    
                //! optional
                $sBook->table_id = isset($req->table_id) ? $req->table_id : 0   ;
                
                $sBook->total_price = isset($req->total_price) ? $req->total_price : "N/A" ;
                $sBookingId = $sBook->save() ;
    
                if($sBookingId){
                    return response()->json(['status' => true]) ;
                }else{
                    return response()->json(['status' => false]) ;
                }

            }

            

        }catch(Exception $e){
            echo $e->getMessage() ;
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'error' => $e->getMessage()]) ;
                 
     }
    }

    //! view the booking list

    public function viewBookingList(){

        return view('view_bookings_list') ;
    }

    //! fetch boking details
    public function fetchBookingListDetails(Request $req ){

        try{
            
            $fromDate  = isset($req->fromdate) ? date('Y-m-d 00:00:00' ,  strtotime($req->fromdate)) : ""  ;
            $todate  = isset($req->todate) ?  date('Y-m-d 23:59:59' ,  strtotime($req->todate)) : ""  ;
            $sResponse = isset($req->response)  ? $req->response : false  ;
         


            $sSql = DB::table("{$this->sBookingTable} as bok")
                    ->leftJoin("{$this->sRegistereduser} as user" ,'user.reg_user_id' ,'=' ,'bok.user_id')
                    ->leftJoin('restaurants as res' ,'res.id' ,'=' ,'user.rest_id')
                    ->where('bok.added_by',session('customer_id'))
                    ->where('bok.deleted', '0') ;
                  

                    if($fromDate != '' && $todate !=''){
                      //  dd( $fromDate , $todate ) ;
                       $sResults =   $sSql->whereBetween('bok.created_at',[$fromDate ,$todate]) ;
                    }

            
                $sResults  =  $sSql->select( 'user.*' ,'bok.*' ,'res.name as restName') 
                            ->get() ;

              
            if($sResults){
                if($sResponse){
                    return json_decode($sResults) ;
                }
                return response()->json(['status' => true , 'book' => $sResults ]) ;
                
            }else{
                if($sResponse){
                    
                    return "Error Occured";
                }
                return response()->json(['status' => true , 'book' => $sResults ]) ;
            }
            
        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                 
     }
        
    }


        //! remove the booking data
        public function removeBookedTableData(Request $req){
            try{

               $sBookId = $req->id ;
               $sBook =  BookingManagemnetModel::where('id' ,$sBookId)->delete() ;

               if( $sBook){
                return response()->json(['is_deleted' => true  ]) ;
               }else{
                return response()->json(['is_deleted' => false  ]) ;
               }


               
            }catch(Exception $e){
                // session(['msg' => config('workflow.E2')]) ;
                 ErrorLogger::logError($e->getMessage());
                 return response()->json(['is_deleted' => false ,  'error' => $e->getMessage()]) ;
                     
         }
        }

        //! check user registered email
        public function checkRegisteredUserEmail(Request $req){
            try{
                $sRegemail = $req->email ;

                $sUers =  RegistrationUserModel::where('reg_user_email', $sRegemail)->get() ;



                if($sUers->count() > 0 ){
                    return response()->json(['status' => true , 'verified' => true ]) ;  
                }else{
                    return response()->json(['status' => true , 'verified' => false ]) ;  
                }




            }catch(Exception $e){
                // session(['msg' => config('workflow.E2')]) ;
                 ErrorLogger::logError($e->getMessage());
                 return response()->json(['status' => false , 'verified' => false ]) ;  
                     
         }
        } 
    
}