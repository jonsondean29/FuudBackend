<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Mail\BookingSuccessMail;
use App\Mail\InvoiceMailTempalte;
use App\Models\BookingLogsModel;
use App\Models\BookingManagemnetModel;
use App\Models\RegistrationUserModel;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\CssSelector\Node\FunctionNode;

use function Laravel\Prompts\table;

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
    //        view('user_booking' ,['type' =>  $sTypeParam , 'data' =>re  $sUser]) ;
    //     }
    // }
    
    //! book table as a guest user
    public function bookTableUserGuests(Request $req){




        try{
            $sTableAvailFlag = $req->availFlag ;
            $sRestId = (int)$req->rest_id ;
            $aBookedDate = $req->booked_date  ?  date('Y-m-d', strtotime($req->booked_date))  : date('Y-m-d') ;
            $aNoOfGuests = (int)$req->no_of_guests ;

            $sIsEndUser =  '0' ;

            if($req->end_user){
                $sIsEndUser =  '1' ;
            }


            //! check if the seats are low than the guests
            if($sTableAvailFlag !== null &&  $sTableAvailFlag){
                // $sGetBookingsLogs = BookingLogsModel::where('rest_id' ,$sRestId)->where('book_date' , $aBookedDate)
                //                     ->select('busy_seats' , 'avail_seats')->first() ;
                            
                // if($sGetBookingsLogs ){
                
                //     if($sGetBookingsLogs->avail_seats <  $aNoOfGuests ){
                    
                //         return response()->json(['status' => false ,'availSeats' => 0  ]) ;
                //     }
                // }
                // dd("ehre ") ;
                $sGetBookingsLogs = BookingLogsModel::where('rest_id', $sRestId)
                            ->where('book_date', $aBookedDate)
                            ->select('busy_seats', 'avail_seats')
                            ->first();
                    // dd($sGetBookingsLogs) ;
                        if ($sGetBookingsLogs) {
                            if ($sGetBookingsLogs->avail_seats < $aNoOfGuests) {
                                return response()->json(['status' => false, 'availSeats' =>  0]);
                            } 
                        }

            }

            
            //! add the user details here
            $sRegUser = new RegistrationUserModel() ;
            $sRegUser->reg_user_fname = $req->guest_fname ;
            $sRegUser->reg_user_lname = $req->guest_lname ;
            $sRegUser->reg_user_email = $req->guest_email ;
            $sRegUser->reg_user_phone = $req->guest_phone ;
            $sRegUser->no_of_guests =  $aNoOfGuests ;
            $sRegUser->rest_id = $sRestId ;
            $sRegUser->is_reg  = $req->is_reg != null ? $req->is_reg  : '0' ;
            $sRegUser->is_end_user = $sIsEndUser ;
            $sRegUser->added_by = session('customer_id') !== null ?  session('customer_id') : 0 ;

            //! add country country_id
            $sRegUser->country_id =  0 ;
            $sRegUser->country =  $req->docuntry ;
            $sRegUser->state =  $req->state ;
            $sRegUser->city =  $req->city ;

            $sUserId = $sRegUser->save() ;

            //! fetch the customer owner details
            $sFetchOwnermail = DB::table('restaurants as rest')
                                ->leftJoin('fuud_customer_details as cust' , 'cust.cust_id','=' , 'rest.added_by') 
                                ->where('rest.id' ,'='  ,  $sRestId ) 
                                ->select('cust.cust_email_id' , 'rest.name as restName')
                                ->first();
            
            
            if($sRegUser->reg_user_id){

                      //! apply the coupon here
                    if($req->restCouponId && isset($req->restCouponId)){
                            $sCoup = DB::table('couponsuses')
                                        ->insert([
                                            'couponid' => $req->restCouponId ,
                                            'userid'  =>  $sRegUser->reg_user_id ,
                                            'restroid'  => $sRestId ,
                                            'createdon' => date('Y-m-d H:i:s') ,
                                            'updatedon' => date('Y-m-d H:i:s')
                                        ]);
                    }
                
                $sBook = new BookingManagemnetModel() ;
                $sBook->user_id = $sRegUser->reg_user_id ;
                $sBook->time_slot = $req->time_slot ;
                $sBook->bussiness_hour_day = $req->bussiness_hour_day ;
                $sBook->bussiness_hour_time = $req->bussiness_hour_time ;
                
                $sBook->booked_date = $aBookedDate ;
                $sBook->added_by = session('customer_id') !== null ?  session('customer_id') : 0  ;
                $sBook->deleted = '0' ;
                

                //! optional
                $sBook->table_id = isset($req->table_id) ? $req->table_id : 0   ;
                
                $sBook->total_price = isset($req->total_price) ? $req->total_price : "N/A" ;

                //! generate the uniques booking id and save 
                $sGetBookingUniqueId = $this->generateBookingID($sFetchOwnermail->restName , $req->guest_fname  )  ;
                $sBook->booking_unique_id = $sGetBookingUniqueId  ;

                //! get the restaurant Map url 
                $sUrl = $req->url_maps ;

                $sBookingId = $sBook->save() ;
    
                if($sBookingId){

                    //! add the booking logs for the user
                    $sGetBookingsLogs = BookingLogsModel::where('rest_id' ,$sRestId)->where('book_date' , $aBookedDate)->first() ;
                            
                                        
                    if( $sGetBookingsLogs ){
                        // $sGetBookingsLogs->avail_seats = 

                           $availSeats = $sGetBookingsLogs->avail_seats - $aNoOfGuests;
                            $busySeats = $sGetBookingsLogs->busy_seats + $aNoOfGuests;

                            // Ensure availSeats does not go below 0
                            $availSeats = max(0, $availSeats);

                            $sGetBookingsLogs->avail_seats = $availSeats;
                            $sGetBookingsLogs->busy_seats = $busySeats;

                            $sGetBookingsLogs->save();

                    }else{
                        $sGetAvalTable = DB::table('restaurant_tables as resTab')
                                        ->where('rest_id' ,  $sRestId )->sum('max_cover') ;

                        $sBokLog  =  new BookingLogsModel() ;
                        $sBokLog->rest_id = $sRestId ;
                        $sBokLog->no_of_guests = $aNoOfGuests ;
                        $sBokLog->book_date = $aBookedDate ;
                        $sBokLog->slot_day = $req->bussiness_hour_day ;
                        $sBokLog->total_seats = (int)$sGetAvalTable  ;
                        
                        $sBokLog->busy_seats =    $aNoOfGuests  ;
                        $sBokLog->avail_seats =  (int)$sGetAvalTable - $aNoOfGuests ;
                        $sBokLog->added_by =    session('customer_id') !== null ?  session('customer_id') : 0 ;
                        $sBokLog->updated_by =  session('customer_id') !== null ?  session('customer_id') : 0 ;
                        $sBokLog->updated_ip =   $req->ip()  ;
                        $sBokLog->Save() ;

                    }
                    

                    $sDayConvert = ucfirst($req->bussiness_hour_day) ;
                    $aBookedDateConverted =  date('Y-m-d', strtotime($aBookedDate)) ;
                    
                    //!mail to the user
                    $sMsg = "Your booking has been successfully scheduled for {$req->bussiness_hour_time} on {$sDayConvert} {$aBookedDateConverted} {$sFetchOwnermail->restName}  . Your Booking ID is: {$sGetBookingUniqueId}." ;
                   
                    Mail::to($sRegUser->reg_user_email)->send(new BookingSuccessMail($sMsg , $sUrl , false )) ;


                    $sOwnerMsg =  "Booking confirmed for {$req->guest_fname} {$req->guest_lname} on {$sDayConvert} {$aBookedDateConverted} {$sFetchOwnermail->restName}  with  Booking ID : {$sGetBookingUniqueId}.";
                    Mail::to($sFetchOwnermail->cust_email_id)->send(new BookingSuccessMail($sOwnerMsg ,'' , true)) ;
                    
                    
                    return response()->json(['status' => true ,'bookingId' => $sGetBookingUniqueId ]) ;
                }else{
                    return response()->json(['status' => false]) ;
                }

            }

        }catch(Exception $e){
                echo $e->getMessage();die;
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'error' => $e->getMessage()]) ;
                 
     }
    }

    //! generate uniques booking unique id
    private function generateBookingID($restaurantName, $customerName) {
        // Validate input
        if (empty($restaurantName) || empty($customerName)) {
            return false;
        }
    
        $restaurantPrefix = substr(strtoupper($restaurantName), 0, 3);
        $customerPrefix = substr(strtoupper($customerName), 0, 3);
        $timestamp = time();
        $randomString = $this->generateRandomString();
        $bookingID = $restaurantPrefix . $customerPrefix . $timestamp . $randomString;
    
        return $bookingID;
    }
    
    private function generateRandomString($length = 6) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $randomString;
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

            $sRestAllBok = $req->restAllBook ? $req->restAllBook : false ;
            $sRestId = $req->restId ?  $req->restId : false ; 


            $sFilerRestId = isset($req->filterRestId)  ?  (int)$req->filterRestId : 0 ;
            $sFilercatId = isset($req->filterCatId)  ? (int) $req->filterCatId : 0 ;

            $sFilercountryId = isset($req->countryId)  ?  $req->countryId : 0 ;

            


            //! apply condition for the rest users admin



            if(session('parent_id') !== null && session('parent_id')){

                $sSql = DB::table("{$this->sBookingTable} as bok")
                        ->leftJoin("{$this->sRegistereduser} as user", 'user.reg_user_id', '=', 'bok.user_id')
                        ->leftJoin('restaurants as res', 'res.id', '=', 'user.rest_id')
                        ->leftJoin('fuud_restaurant_users as resuser', function($join) {
                            $join->on(DB::raw("FIND_IN_SET(res.id, CONCAT(',', resuser.user_rest_mapping, ',') )"), '>', DB::raw("0"));
                        })
                        ->where('resuser.id', session('customer_id')) ;

                        if($sRestId){
                            $sSql->where('res.id' , $sRestId ) ;
                        }


                        //! filter applied from bookign page 
                        if($sFilerRestId && $sFilerRestId > 0){
                            $sSql->where('res.id' , $sFilerRestId ) ;
                        }

                        //! filter applied from bookign page 
                        if($sFilercatId && $sFilercatId > 0){
                            $sSql->whereRaw("FIND_IN_SET(?, res.categoryid)", [$sFilercatId]);
                        }
         
     

                        if($sRestAllBok == false){
                            // $sSql->where('user.is_end_user', '0')
                            // ->where('bok.deleted', '0') ;

                        }
            
            

                        if($fromDate != '' && $todate !=''){
                            $sResults =   $sSql->whereBetween('bok.created_at',[$fromDate ,$todate]) ;
                        }

                        // dd( $sResults->toSql() ) ;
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
                
            }else{

                //! query for super admin and admin
                
                $sSql = DB::table("{$this->sBookingTable} as bok")
                        ->leftJoin("{$this->sRegistereduser} as user" ,'user.reg_user_id' ,'=' ,'bok.user_id')
                        ->leftJoin('restaurants as res' ,'res.id' ,'=' ,'user.rest_id') ;
                        // ->leftJoin('fuud_restaurant_users as resUser', function($join) {
                        //     $join->on(DB::raw("FIND_IN_SET(res.id, resUser.user_rest_mapping)"), '>', DB::raw("0"));
                        // })


                        if(session('customer_type') !== 1 ) {
                            $sResults = $sSql->where('res.added_by',session('customer_id')) ;
                        }

                        // dd($sFilercountryId) ;

                        if($sFilercountryId){
                            $sCntry = DB::table('countries')
                                        ->whereRaw('LOWER(short_name)= ?' , [strtolower($sFilercountryId)])->select('country_name')->first() ;

                            // $sCntry
                            $sSql->whereRaw("LOWER(country)= ? " ,  [strtolower($sCntry->country_name)] ) ;
                        }


                        if($sRestId){
                            $sSql->where('user.id' , (int)$sRestId ) ;
                        }

                        //! filter applied from bookign page 
                        if($sFilerRestId && $sFilerRestId > 0){
                            $sSql->where('res.id' , $sFilerRestId ) ;
                        }
                        
                        //! filter applied from bookign page 
                        if($sFilercatId && $sFilercatId > 0){
                            $sSql->whereRaw("FIND_IN_SET(?, res.categoryid)", [$sFilercatId]);
                        }
                                 

                        if($sRestAllBok == false){
                            // $sSql->where('user.is_end_user', '0')
                            // ->where('bok.deleted', '0') ;

                        }

                    if($fromDate != '' && $todate !=''){

                       $sResults =   $sSql->whereBetween('bok.created_at',[$fromDate ,$todate]) ;
                    }

            
                $sResults  =  $sSql->select( 'user.*' ,'bok.*' ,'res.name as restName' ) 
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

               $sBookId = (int)$req->id ;

                // dd(   $sBookId) ;
               
               $sBook =  BookingManagemnetModel::where('user_id' ,$sBookId)->delete() ;



               if( $sBook){
                return response()->json([ 'status' => true ,  'is_deleted' => true  ]) ;
               }else{
                return response()->json([ 'status' => false ,  'msg' => config('workflow.E1')  ]) ;
               }


               
            }catch(Exception $e){

                // session(['msg' => config('workflow.E2')]) ;
                 ErrorLogger::logError($e->getMessage());
                 return response()->json([ 'status' => false ,  'msg' => config('workflow.E1')  ]) ;
                     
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


        //! search options

        public function searchEnUserOrderAndEmail(Request $req){
                try{

                    $sOrderId = $req->query('bookingId') ;
                    $sEmail = $req->query('email') ;

                    // dd($sOrderId);

                    // sBookingTable
                    $sGetuser = DB::table("{$this->sRegistereduser} as reg")->leftJoin("{$this->sBookingTable} as book" , 'reg.reg_user_id','=','book.user_id') ;


                    if($sOrderId != '' || $sOrderId != null){
                        $sGetuser->where('book.booking_unique_id', $sOrderId ) ;
                    }

                    if($sEmail != '' || $sEmail != null){
                        $sGetuser->where('reg.reg_user_email', $sEmail ) ;
                    }

                   $sResult = $sGetuser->get() ;

                   if( $sResult){

                        return view('view_User_by_search' , ['data' => $sResult]) ;
                        // return response()->json(['status' => true , 'data' => $sResult]) ;
                   }
           
                    
                }catch(Exception $e){
                    // session(['msg' => config('workflow.E2')]) ;
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;  
                
            }

        }


        //! add the end user list details
        public function viewEndUserBookingList(){
            try{

 

                return view('view_endUser_list') ;

                }catch(Exception $e){
                    // session(['msg' => config('workflow.E2')]) ;
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;  
                
            }
        }

        
        //! view end user list
        public function viewUserUserBookingList(){
                try{

                    return view('view_guestuser_list') ;
                }catch(Exception $e){
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                        
            }
            
        }

        //! fetch the list here
        public function fetchEndUserBookingList(Request $req){

            try{
            
                $fromDate  = isset($req->fromdate) ? date('Y-m-d 00:00:00' ,  strtotime($req->fromdate)) : ""  ;
                $todate  = isset($req->todate) ?  date('Y-m-d 23:59:59' ,  strtotime($req->todate)) : ""  ;
                $sResponse = isset($req->response)  ? $req->response : false  ;

                $sRestId  = isset($req->restId)  ? (int)$req->restId : 0; 

                //! on single user list with email
                $sUserId  = $req->userMail ;

                $sPanelBook = $req->panelBook ?  $req->panelBook  : false ;


                $sIsReg = $req->isreg  ?  $req->isreg : false ;  
                $TypeReg = $req->type  ?  $req->type   : false ;

                // $sPanelBooking = $req->type  ?  $req->type   : false ;
    
                
                //! apply condition for the restaurant users admin
                if(session('parent_id') !== null && session('parent_id')){
    
                            $sSql = DB::table("{$this->sBookingTable} as bok")
                            ->leftJoin("{$this->sRegistereduser} as user" ,'user.reg_user_id' ,'=' ,'bok.user_id')
                            ->leftJoin('restaurants as res', 'res.id', '=', 'user.rest_id')
                            ->leftJoin('fuud_restaurant_users as resuser', function($join) {
                                $join->on(DB::raw("FIND_IN_SET(res.id, CONCAT(',', resuser.user_rest_mapping, ',') )"), '>', DB::raw("0"));
                            })
                            ->where('resuser.id', session('customer_id'))
                            ->where('bok.deleted', '0') ;

                            if(isset($sUserId) && $sUserId != null){
                                $sSql->where('user.reg_user_email' , $sUserId ) ;
                            }

                            if($TypeReg === false){
                                if($sIsReg){
                                    $sSql->where('user.is_reg' , '1' ) ;
                                }else{
                                    $sSql->where('user.is_reg' , '0' ) ;

                                }
                  
                            }else{
                                if($TypeReg === 'guest'){
                                    $sSql->where('user.is_reg' , '0' ) ;
                                }else{
                                    $sSql->where('user.is_reg' , '1' ) ;
                                }

                            }

                            if($sPanelBook == false){
                                if($sIsReg == 'true'){
                                    $sSql->where('user.is_end_user' , '1')
                                    ->where('bok.deleted', '0') ;
                                }
                            }
                              
                           
                        
    
                            if($fromDate != '' && $todate !=''){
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
                    
                }else{

                    //! apply condition for the owners and super admin
                    
                    $sSql = DB::table("{$this->sBookingTable} as bok")
                            ->leftJoin("{$this->sRegistereduser} as user" ,'user.reg_user_id' ,'=' ,'bok.user_id')
                            ->leftJoin('restaurants as res' ,'res.id' ,'=' ,'user.rest_id') ;



                            if($sRestId > 0){
                                $sResults = $sSql->where('user.rest_id', $sRestId) ;
                            }
    
                            if(session('customer_type') !== 1 ) {
                                $sResults = $sSql->where('res.added_by',session('customer_id')) ;
                            }

                            if(isset($sUserId) && $sUserId != null){
                                $sSql->where('user.reg_user_email' , $sUserId ) ;
                            }


                            // dd($TypeReg);
                            
                            if($TypeReg === false){
                                // dd($sIsReg) ;
                                if($sIsReg == 'true'){
                                    $sSql->where('user.is_reg' , '1' ) ;
                                }else{
                                    $sSql->where('user.is_reg' , '0' ) ;

                                }

                              
                            }else{
                               
                                if($TypeReg === 'guest'){
                                    $sSql->where('user.is_reg' , '0' ) ;
                                }
                                if($TypeReg === 'registered'){
                                    $sSql->where('user.is_reg' , '1' ) ;
                                }

                            }
                            //! add rhe end user condition

                            if($sPanelBook == false){
                                if($sIsReg == 'true'){
                                    // $sSql->where('user.is_end_user' , '1')
                                    $sSql ->where('bok.deleted', '0') ;
                                }
                            
                            
                           }
                             
                          
                       
                       
                        if($fromDate != '' && $todate !=''){

                           $sResults =   $sSql->whereBetween('bok.created_at',[$fromDate ,$todate]) ;
                        }
                        
                        if(session('customer_type') === 1 ) {
                            $sResults = $sSql
                            ->select('user.*', 'bok.*', 'res.name as restName',
                                DB::raw('(SELECT COUNT(*) FROM wishlist WHERE wishlist.userid = user.reg_user_id) as wishCount'),
                                DB::raw('(SELECT COUNT(*) FROM beenlist WHERE beenlist.userid = user.reg_user_id) as beenCount'),
                                DB::raw('(SELECT COUNT(*) FROM gototrylist WHERE gototrylist.userid = user.reg_user_id) as tryCount')
                            )
                            ->get();
                        
                        }else{
                
                            $sResults  =  $sSql->select( 'user.*' ,'bok.*' ,'res.name as restName') 
                                        ->get() ;
                        }
    
                  
                if($sResults){
                    if($sResponse){
                        return json_decode($sResults) ;
                    }
                    return response()->json(['status' => true , 'book' => $sResults ]) ;
                    
                }else{
                    if($sResponse){
                        
                        return config('workflow.E1') ;
                    }
                    return response()->json(['status' => true , 'book' => $sResults ]) ;
                }
            }
                
            }catch(Exception $e){
                 ErrorLogger::logError($e->getMessage());
                 return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                     
         }
        }

        //! open for the wish , been and try list
        public function fetchEnduserRestaurantList(Request $req){

                try{

                    $sTypeList  = $req->query('type') ;
                    $sUserId = $req->query('userId') ;

                    $sGetResultList  = '' ;


                    if(session('customer_type') === 1){

         

                    if($sTypeList === 'wishlist'){
 
                        $sGetResultList = DB::table('wishlist as wish')
                                                ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','wish.userid') 
                                                ->leftJoin('restaurants as res' ,'res.id','=' ,'wish.restroid')
                                                ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                                ->select('res.name as restName' , 'res.mainimg' ,'res.description' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                    'cust.cust_last_name as ownerLastName'
                                                )
                                                ->where('user.reg_user_id', $sUserId )
                                                ->get() ;

                        // dd($sGetResultList) ;

                        return view('open_endUser_rest_list'  ,['data'=> $sGetResultList  , 'type' => 'Favourite' ]) ;

                    }

                    if($sTypeList === 'beenlist'){
 
                        $sGetResultList = DB::table('beenlist as been')
                                                ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','been.userid') 
                                                ->leftJoin('restaurants as res' ,'res.id','=' ,'been.restroid')
                                                ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                                ->select('res.name as restName','res.mainimg' ,'res.description' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                    'cust.cust_last_name as ownerLastName'
                                                )
                                                ->where('user.reg_user_id', $sUserId )
                                                ->get() ;


                        return view('open_endUser_rest_list'  ,['data'=> $sGetResultList  , 'type' => 'Been' ]) ;

                    }

                    if($sTypeList === 'trylist'){
 
                        $sGetResultList = DB::table('gototrylist as try')
                                                ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','try.userid') 
                                                ->leftJoin('restaurants as res' ,'res.id','=' ,'try.restroid')
                                                ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                                ->select('res.name as restName' ,'res.mainimg' ,'res.description' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                    'cust.cust_last_name as ownerLastName'
                                                )
                                                ->where('user.reg_user_id', $sUserId )
                                                ->get() ;


                        return view('open_endUser_rest_list'  ,['data'=> $sGetResultList  , 'type' => 'Been' ]) ;

                    }
                    


                }


             

                }catch(Exception $e){
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                        
            }
        }


        //! show the end user list
        public function showEndUserInfoDetails(Request $req){


            try{

                $sUserId = $req->query('userId') ;
                $sType = $req->query('type') ?  $req->query('type') : false ;

                if(!$sUserId){
                    return redirect()->route('customer.admin_panel') ;
                }

                $sGetUser = RegistrationUserModel::leftJoin("fuud_booking_management as book" , 'book.user_id' , '=' , 'fuud_registered_users.reg_user_id')
                            ->where('fuud_registered_users.reg_user_id' , $sUserId )->first() ;

                //! get is been fav and try list 

 
                    $sGetWishList = DB::table('wishlist as wish')
                                            ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','wish.userid') 
                                            ->leftJoin('restaurants as res' ,'res.id','=' ,'wish.restroid')
                                            ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                            ->select('res.name as restName' , 'res.mainimg' , 'res.shortdescription' ,'res.description' ,'res.docuntry' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                'cust.cust_last_name as ownerLastName'
                                            )
                                            ->where('user.reg_user_id', $sUserId )
                                            ->get() ;


                    $sGetBeenList = DB::table('beenlist as been')
                                            ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','been.userid') 
                                            ->leftJoin('restaurants as res' ,'res.id','=' ,'been.restroid')
                                            ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                            ->select('res.name as restName','res.mainimg' ,'res.description' ,'res.shortdescription' ,'res.docuntry'  , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                'cust.cust_last_name as ownerLastName'
                                            )
                                            ->where('user.reg_user_id', $sUserId )
                                            ->get() ;



                    $sGetTryList = DB::table('gototrylist as try')
                                            ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','try.userid') 
                                            ->leftJoin('restaurants as res' ,'res.id','=' ,'try.restroid')
                                            ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                            ->select('res.name as restName' ,'res.mainimg' ,'res.description' , 'res.shortdescription' ,'res.docuntry'  ,'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                'cust.cust_last_name as ownerLastName'
                                            )
                                            ->where('user.reg_user_id', $sUserId )
                                            ->get() ;

                 

                $sFinalUserArray = [
                    'userData' =>  $sGetUser , 
                    'favList' =>  $sGetWishList , 
                    'beenList' =>  $sGetBeenList , 
                    'tryList' =>  $sGetTryList , 
                ];
                



                return view('enduserBooking.single_end_user_details' , ['alldata' => $sFinalUserArray , 'type' => $sType ]) ;

            }catch(Exception $e){
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                        
            }
        }

        //! view restaurant all booking
        public function viewRestaurantAllBookingList(Request $req){
                    try{

                     $sRestID = $req->query('restId') ;  
                    
                    return view('view_rest_all_booking'  , ['restId' => $sRestID]) ;
                        
                        
                    }catch(Exception $e){
                        ErrorLogger::logError($e->getMessage());
                        return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                            
                    }
        }

        //! open restaurants all marks
        public function viewUserMarkedRestaurants(Request $req){
                try{

                    $sId =   $req->query('restId') ;
                    $sType =  $req->query('type') ;

                    return view('view_favbeentry_list', ['restId' => $sId  , 'Type' => $sType ]) ;
                    
                }catch(Exception $e){
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                        
            }

        }

        public function fetchRestaurantAllMarkedList(Request $req){
            try{

                $sTypeList  = $req->type ;
                $sRestId = $req->restId ; 
                $sFromDate =  isset($req->fromDate) ? date('Y-m-d 00:00:00' ,  strtotime($req->fromDate)) : ""  ;
                $sToDate =  isset($req->toDate) ? date('Y-m-d 23:59:59' ,  strtotime($req->toDate)) : ""  ;

                $sGetResultList  = '' ;



                        if($sTypeList === 'favorites'){

                                $sGetResultList = DB::table('wishlist as wish')
                                                        ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','wish.userid') 
                                                        ->leftJoin('restaurants as res' ,'res.id','=' ,'wish.restroid')
                                                        ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                                        ->select('res.name as restName' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                            'cust.cust_last_name as ownerLastName'
                                                        )
                                                        ->where('res.id', $sRestId ) ;
                                                        

                                            if($sFromDate != '' && $sToDate !=''){
                                                $sGetResultList->whereBetween('wish.createdon',[$sFromDate ,$sToDate]) ;
                                             }
                                              
                                            $sResullt =   $sGetResultList->get() ;


                                if($sGetResultList){
                                    return response()->json(['status' => true , 'data' => $sResullt]) ;
                                }else{
                                    return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
                                }

                            }

                            if($sTypeList === 'beenlist'){

                                $sGetResultList = DB::table('beenlist as been')
                                                        ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','been.userid') 
                                                        ->leftJoin('restaurants as res' ,'res.id','=' ,'been.restroid')
                                                        ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                                        ->select('res.name as restName' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                        'cust.cust_last_name as ownerLastName'
                                                        )
                                                        ->where('res.id', $sRestId ) ;
                                                        

                                    if($sFromDate != '' && $sToDate !=''){
                                        $sGetResultList->whereBetween('been.createdon',[$sFromDate ,$sToDate]) ;
                                     }
                                      
                                    $sResullt =   $sGetResultList->get() ;
            



                                if($sGetResultList){
                                    return response()->json(['status' => true , 'data' => $sResullt]) ;
                                }else{
                                    return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
                                }

                            }

                            if($sTypeList === 'trylist'){

                                $sGetResultList = DB::table('gototrylist as try')
                                                        ->leftJoin('fuud_registered_users as user' , 'user.reg_user_id' ,'=','try.userid') 
                                                        ->leftJoin('restaurants as res' ,'res.id','=' ,'try.restroid')
                                                        ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=' ,'res.added_by')
                                                        ->select('res.name as restName' , 'user.*' ,'cust.cust_first_name as ownerFirstName' ,
                                                        'cust.cust_last_name as ownerLastName'
                                                        )
                                                        ->where('res.id', $sRestId )  ;
                                                        

                                if($sFromDate != '' && $sToDate !=''){
                                    $sGetResultList->whereBetween('try.createdon',[$sFromDate ,$sToDate]) ;
                                 }
                                  
                                $sResullt =   $sGetResultList->get() ;
                                


                                if($sGetResultList){
                                    return response()->json(['status' => true , 'data' => $sResullt]) ;
                                }else{
                                    return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
                                }
                            }
                            



            

                }catch(Exception $e){
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
                        
            }
        }

        //! view user booking details
        public function viewUserBookingDetail(Request $req){

                try{

                    $sUserId = $req->query('bookingId') ?  $req->query('bookingId') : 0;
                    // dd( $sUserId);
                    if(!$sUserId){
                        return redirect()->route('book.view_bookings_list') ;
                    }

                     $sBookDetail = DB::table("{$this->sBookingTable} as bok")
                                    ->leftJoin("{$this->sRegistereduser} as user" ,'user.reg_user_id' ,'=' ,'bok.user_id')
                                    ->leftJoin('restaurants as res' ,'res.id' ,'=' ,'user.rest_id') 
                                    ->select('bok.*' , 'user.reg_user_fname' , 'user.reg_user_lname' ,'user.reg_user_email' ,'user.reg_user_phone' ,
                                    'user.country' ,'user.state' ,'user.city' , 'user.no_of_guests' ,
                                    'res.name as restName' , 'res.shortdescription' ,'res.mainimg')
                                    ->where('bok.booking_unique_id' , $sUserId )->first() ;

                    
                    
                    return view('enduserBooking.single_booking_details' ,['alldata' => $sBookDetail]);

                }catch(Exception $e){
                    // echo $e->getMessage();die;
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
                        
            }

        }

        //! send invoice
        public function sendInvoiceEmailUser(Request $req){
            try{

                $sBookignID = isset($req->bokID ) ? $req->bokID : false ;
   
                if($sBookignID){

                    // dd($sBookignID) ;

                    // $sBookignID = $req->query('bookId') ;

                    $sGetUser = RegistrationUserModel::leftJoin('fuud_booking_management as book' , 'book.user_id' , "=" ,'fuud_registered_users.reg_user_id')
                                ->leftJoin('restaurants as rest' , 'rest.id' , '=' , 'fuud_registered_users.rest_id')
                                ->where('book.booking_unique_id' , $sBookignID )->first()->toArray() ;
            
            
            
                    $date = new DateTime($sGetUser['booked_date']);
            
                        // Get the day
                        $day = $date->format('d');
            
                        // Get the month
                        $month = $date->format('M');
            
                        // Get the year
                        $year = $date->format('Y');
            
                        $sCompleteDate = $day ." ". $month ." ,". $year ;
            
            
                    $data = [
                        'name' => $sGetUser['reg_user_fname'] ." ". $sGetUser['reg_user_lname']  ,
                        'booking_id' => $sBookignID ,
                        'phone' =>   $sGetUser['reg_user_phone'],
                        'restaurant' =>  $sGetUser['name'] ,
                        'email' => $sGetUser['reg_user_email'] ,
                        'booking_day' => $sGetUser['bussiness_hour_day'] ,
                        'booking_time'  =>date('H:i' , strtotime( $sGetUser['bussiness_hour_time'] )),
                        'booking_date' => $sCompleteDate ,
                        'guests' => $sGetUser['no_of_guests'] ,
                        'country' => $sGetUser['country'] ,
                        'state' => $sGetUser['state'] ,
                        'city' => $sGetUser['city'] ,
            
                    ];
            
                    // dd($data) ;
                   
                    Mail::to($sGetUser['reg_user_email'])->send(new InvoiceMailTempalte( $data )) ;

                    if( $data){
                        return response()->json(['status' => true]);
                    }else{
                        return response()->json(['status' => false]);
                    }
        
                }

            }catch(Exception $e){
                // echo $e->getMessage();die;
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
                    
        }


        }
    
}