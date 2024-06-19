<?php

namespace App\Http\Controllers;

use App\Mail\customerOtpRegisterMail;
use App\Models\AuthenticationCustModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Helpers\ErrorLogger ;
use App\Models\CountriesModel;
use App\Models\GetOtpModel;
use App\Models\RestaurantUserModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthenticationController extends Controller
{
    public function authLoginPage(){
        return view('Authentication.customer_login');
    }
    public function authRegistrationPage(){
        return view('Authentication.customer_new_registration') ;
    }


    public function authRegistrationOwnerPage(){
        return view('Authentication.owner_new_registration') ;
    }

    public function registerCustomerData(Request $req){
        
        $sAddedon = date('Y-m-d h:i:s') ;
        $sDeleted =  0 ;
        $sOtp  = random_int(100000,999999) ;
        $sOtpExpiryTime = time()+ 4*60  ;


            try{

              //! Submit the data recevied here
              $sCust = new AuthenticationCustModel() ;
              $sCust->cust_first_name  = $req->cust_first_name ;
              $sCust->cust_last_name  = $req->cust_last_name ;
              $sCust->cust_email_id  = $req->cust_email_id ;
              $sCust->cust_phone_no  = $req->cust_phone_no ;
              $sCust->cust_password  =  Hash::make($req->cust_password) ;

              $sCust->cust_bio  = $req->cust_bio ;
              $sCust->cust_state  = isset($req->cust_state) ? $req->cust_state : "N/A" ;
              $sCust->cust_postal  = isset($req->cust_postal) ? $req->cust_postal : "N/A" ;
              $sCust->cust_country  = isset($req->cust_country) ? $req->cust_country : "N/A" ;
              $sCust->cust_city  = isset($req->cust_city) ? $req->cust_city : "N/A" ;

              //! get country id 
              $sCountrId = DB::table('countries')->where('country_name' , trim($req->cust_country))->first() ;
              $sCust->cust_country_id  = isset($sCountrId->id) ?  $sCountrId->id :  0 ;
            //   cust_city

              $sCust->deleted =    $sDeleted ;
              $sCust->type =    2 ;

              //! added by super
              //! if 0 then no if 1 then yes

              $sCust->added_by_super  = '1' ;
              $sCust->super_admin_id  = session('customer_id') ;
              
              $sCust->added_on = now() ;

            
                if ($req->file('cust_profile_pic')) {
                    $imageName = time()."_". $req->file('cust_profile_pic')->getClientOriginalName() ;
                    
							//! store the image to other locations
							$disk = 'profileImg';
							$directory = '';
							$uploadedFile = $req->file('cust_profile_pic');

							$sUploaded = 	Storage::disk($disk)->putFileAs($directory, $uploadedFile, $imageName);	
							
							$sConstructImgPath = 'resources/profileImage/' . $imageName ;
			

                    
                    if( $sUploaded){
                        $sCust->cust_profile_pic = $sConstructImgPath;
                    }
                    
                }

            
                $sResultCust = $sCust->save();
                
                //! store the session id
                //    session(['customer_id'=> $sCust->cust_id]) ;
                

                //! otp functionality starts here
                //=================================================================
                //===========Functioanlity hidden with the route ===================

               //! insert data into otp table
                //    $sOtpModel = new GetOtpModel() ;
                //    $sOtpModel->create([
                //       'cust_id' => $sCust->cust_id ,
                //      'cust_otp_no' => $sOtp ,
                //      'cust_otp_expiration_time' =>   $sOtpExpiryTime ,
                //      'cust_is_otp_verified' => '0' ,
                //      'deleted' => '0'
                //   ]);


                //   Mail::to($req->cust_email_id)->send(new customerOtpRegisterMail($sOtp)) ;
                //   return redirect()->route('customer.registration_otp')->with('success ','OTP Has been sent') ;
                
                //! otp functionality ends here

                // return  redirect()

                if($sResultCust){
                    session(['msg' => config('workflow.S1')]) ;
                    return redirect()->back() ;
                }else{
                    session(['msg' => config('workflow.E2')]) ;
                    return redirect()->back() ;
                }


            }catch(Exception $e){

                //$errorCode = $e->getCode();
                $errorMessage =  $e->getMessage();
                if (strpos($errorMessage, 'Duplicate entry') !== false) {
                    // MySQL error code for duplicate entry
                    $errorMessage = "Email already exists. Please use a different email address.";
                    session(['errorRegistraion' => $errorMessage ]) ;
                    
                } else {
                    // For other errors, display the general error message
                    $errorMessage = config('workflow.E5') ;
                    session(['errorRegistraion' => $errorMessage ]) ;
                }
                ErrorLogger::logError($e->getMessage());
                return redirect()->back() ;
                
         }
    }


    //! get owner list
    public function openOwnerListPage(){
        return view('Authentication.view_owner_list') ;
    }

    //! open customer list
    public function customerOtpVerification(){
        if(!session('customer_id')){
           return abort(404) ;
        }
        return view('Authentication.customer_otp_verification') ;
   }

   //! fetch all the owners details by super admin
   public function fetchRestOwnerList(Request $req){
        try{

            $sCountryName =  isset($req->countryName) ? $req->countryName :  0 ;
            $sGetCountry = CountriesModel::whereRaw('LOWER(short_name) = ?' , [strtolower($sCountryName)])->select('country_name')->first() ;

            $sGetOwner = AuthenticationCustModel::where('type',2) ;
            // dd($sCountryName) ;
            if($sCountryName ){
                $sGetOwner->whereRaw("LOWER(cust_country) = ?" , [strtolower($sGetCountry->country_name)])  ;
            }
            // dd($sGetOwner) ;
            $sResult =  $sGetOwner->get() ;

            if($sGetOwner){
                return response()->json(['status' => true , 'data' =>  $sResult ]) ;
            }else{
                return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;

            }



        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
        }

   }

   //! remove owner list
   public function removeRestaurantOwnerData(Request $req){

        try{

            $sCustId = $req->id ;
            $sResult = AuthenticationCustModel::where('cust_id' , $sCustId)->delete() ;

            if($sResult){
                return response()->json(['status' => true , 'is_deleted' => true]) ;
            }else{
                return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
        }

   }

   //! update owner detail
   public function updateOwnerDetail(Request $req){
        try{
            $sOwnerId = $req->ownerId ;

            $sCust = AuthenticationCustModel::where('cust_id' , $sOwnerId )->get() ;

            return view('Authentication.update_owner_detail' , ['data' => $sCust] ) ;
            

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
        }


   }

   //! modify the owners whole data here 
   public function modifyOwnerDetails(Request $req){
        

    try{

        $sDeleted =  0 ; 
        $sCustId = $req->cust_id ;
        //! Submit the data recevied here
        $sData =  AuthenticationCustModel::where('cust_id', $sCustId)->get()   ;


        
        $sResultCust = '' ;
        foreach($sData as $sCust){

            $sCust->cust_first_name  = $req->cust_first_name ;
            $sCust->cust_last_name  = $req->cust_last_name ;
            $sCust->cust_email_id  = $req->cust_email_id ;
            $sCust->cust_phone_no  = $req->cust_phone_no ;
            // $sCust->cust_password  =  Hash::make($req->cust_password) ;

            $sCust->cust_bio  = $req->cust_bio ;
            $sCust->cust_state  = isset($req->cust_state) ? $req->cust_state : "N/A" ;
            $sCust->cust_postal  = isset($req->cust_postal) ? $req->cust_postal : "N/A" ;
            $sCust->cust_country  = isset($req->cust_country) ? $req->cust_country : "N/A" ;
            $sCust->cust_city  = isset($req->cust_city) ? $req->cust_city : "N/A" ;

            //! get country id 
            $sCountrId = DB::table('countries')->where('country_name' , trim($req->cust_country))->first() ;
            $sCust->cust_country_id  = isset($sCountrId->id) ?  $sCountrId->id :  0 ;

            $sCust->deleted =    $sDeleted ;
            $sCust->type =    2 ;

                //! added by super
                //! if 0 then no if 1 then yes

                $sCust->added_by_super  = '1' ;
                $sCust->super_admin_id  = session('customer_id') ;
                
                $sCust->added_on = now() ;

        
            if ($req->file('cust_profile_pic')) {
                $imageName = time()."_". $req->file('cust_profile_pic')->getClientOriginalName() ;
                
                $sUploaded = $req->cust_profile_pic->move(base_path('profileImages'), $imageName);
                
                if( $sUploaded){
                    $sCust->cust_profile_pic = $imageName;
                }
                
            }

            $sResultCust = $sCust->update();
        }
            


            if($sResultCust){
                session(['msg' => config('workflow.S2')]) ;
                return redirect()->back() ;
            }else{
                session(['msg' => config('workflow.E2')]) ;
                return redirect()->back() ;
            }
        


        }catch(Exception $e){

            $errorMessage =  $e->getMessage();
            if (strpos($errorMessage, 'Duplicate entry') !== false) {
                // MySQL error code for duplicate entry
                $errorMessage = "Email already exists. Please use a different email address.";
                session(['errorRegistraion' => $errorMessage ]) ;
                
            } else {
                // For other errors, display the general error message
                $errorMessage = config('workflow.E5') ;
                session(['errorRegistraion' => $errorMessage ]) ;
            }
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
            
    }

   }

   
    public function verifyRegistrationOtp(Request $req){
        $sCustomerId = $req->customerId ;
        $sVerifyOtp = $req->verifyOtp ;
        
        $sOtpInfo =   GetOtpModel::where('cust_id', $sCustomerId)->first();
        
        //! Otp Verification logic
        if($sVerifyOtp == $sOtpInfo->cust_otp_no ){
            if($sOtpInfo->cust_otp_expiration_time >= time()){
                $sOtpInfo->cust_is_otp_verified  = '1' ;
                $sOtpInfo->deleted   = '1' ;
                $sOtpInfo->update() ;

                //! flush all sessions data
                session()->forget('user_id');
                session()->flush() ;
                // return redirect()->back()->with("error",'OTP Expired');
                return response()->json(['success' => 'OTP Verified Successfully']) ; 
                
            }else{
                return response()->json(['error' => 'OTP Expired']) ; 
            }
        }else{
            return response()->json(['error' => 'Invalid OTP']) ; 
        }
        
    }

    public function loginWithCredentails(Request $req){

        $sEmailId = $req->cust_email_id ;
        $sPassword = $req->cust_password ;
        try{
        // fetch the user details according to the email id 
        $sVerifyCustomer = AuthenticationCustModel::leftJoin("fuud_user_roles as role" ,'role.id' , '=' , 'fuud_customer_details.type')
                            ->select('fuud_customer_details.*' ,'role.type as typeName')
                            ->where('cust_email_id',  "{$sEmailId}")->first();

        if($sVerifyCustomer){
            
            if( Hash::check(trim($sPassword) , $sVerifyCustomer->cust_password) ){

                //! creating customer session here on auth
                $sCustFullName = $sVerifyCustomer->cust_first_name ." ".  $sVerifyCustomer->cust_last_name  ;
                session(['customer_id'=> $sVerifyCustomer->cust_id , 'customer_name' => $sCustFullName ,
                 'customer_mail' => $sVerifyCustomer->cust_email_id , 'customer_profile_pic' =>  $sVerifyCustomer->cust_profile_pic ,
                 'customer_type' => (int)$sVerifyCustomer->type ,  'customer_type_name' => $sVerifyCustomer->typeName ]) ;

                //! redirection after auth
                return  redirect()->route('customer.admin_panel') ;
            }else   return redirect()->back()->with('error', 'Incorrect Password' ) ;
        }else{

            //! check for the restaurant user 

            // fetch the user details according to the email id 
            $sVerifyCustomerUser = RestaurantUserModel::leftJoin("fuud_user_roles as role" ,'role.id' , '=' , 'fuud_restaurant_users.user_type')
                                    ->select('fuud_restaurant_users.*' ,'role.type as typeName')
                                    ->where('user_email',  "{$sEmailId}")->first();
        
            if($sVerifyCustomerUser){
        
                if( Hash::check(trim($sPassword) , $sVerifyCustomerUser->user_password) ){
                
                    //! creating customer session here on auth
                    $sCustUserFullName = $sVerifyCustomerUser->user_first_name ." ".  $sVerifyCustomerUser->user_last_name  ;
                    
                        session(['customer_id'=> $sVerifyCustomerUser->id , 'customer_name' => $sCustUserFullName ,
                            'customer_mail' => $sVerifyCustomerUser->cust_email_id , 'customer_profile_pic' =>  '' , 
                            'parent_id' =>   $sVerifyCustomerUser->parent_id   , 'customer_type' =>(int) $sVerifyCustomerUser->user_type ,
                            'customer_type_name' => $sVerifyCustomerUser->typeName ]) ;

                    //! redirection after auth
                    return  redirect()->route('customer.admin_panel') ;
                }else   return redirect()->back()->with('error', 'Incorrect Password' ) ;
            }
            
            // return response()->json(['error' => 'Incorrect Email Id']) ;
            return redirect()->back()->with('error', 'Incorrect Email Id' ) ;
        }
        }catch(Exception $e){
            session(['errorRegistraion' => config('workflow.E2') ]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
        }
    }

    //! logout customer from the current session
    public function logoutSession(){
        
        //! flush all the current session
        if(session('customer_id')){
            session()->forget('customer_id');
            session()->forget('customer_name');
            session()->forget('customer_mail');
            session()->flush() ;
            
            return redirect()->route('customer.login_page') ;
            
        }
    }


    //! remove session messages
    public function removeSessionMessages(Request $request)
    {
        $key = $request->input('key');
        $request->session()->forget($key);
        return response()->json(['status' => 'success']);
    }

    //! open user accounts setting page 
    public function openCustomerAccounts(){

        try{
            $sCust = AuthenticationCustModel::where('cust_id' ,session('customer_id'))->get();

            
            return view('account_details' , ['data' =>  $sCust]) ;
          }catch(Exception $e){
              session(['errorRegistraion' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return redirect()->back() ;
         }
    }

    public function updateProfileDetailsFields(Request $req){
        try{

            $sCust =  AuthenticationCustModel::where('cust_id' ,session('customer_id'))->first();

            $sCust->cust_first_name = $req->cust_first_name ;
            $sCust->cust_last_name = $req->cust_last_name ;
            $sCust->cust_state  = isset($req->cust_state) ? $req->cust_state : "N/A" ;
            $sCust->cust_postal  = isset($req->cust_postal) ? $req->cust_postal : "N/A" ;
            $sCust->cust_country  = isset($req->cust_country) ? $req->cust_country : "N/A" ;
            $sCust->cust_phone_no = $req->cust_phone_no ;
            $sCust->cust_bio = $req->cust_bio ;
            $sResult = $sCust->update() ;

            if( $sResult ){
                session(['msg' => config('workflow.S2')]) ;
                return redirect()->back() ;
             }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
             }



        }catch(Exception $e){
            session(['errorRegistraion' => config('workflow.E2')]) ;
           ErrorLogger::logError($e->getMessage());
           return redirect()->back() ;
       }
    }

    //! change profile image
    public function changeCustomerProfileImage(Request $req){
        
        try{
                        $sCust =  AuthenticationCustModel::where('cust_id' ,session('customer_id'))->first();
                        $imageName = '' ;
                        //   $req->cust_profile_pic
                        if ($req->file('profileImage')) {
                            $imageName = time()."_". $req->file('profileImage')->getClientOriginalName() ;
                            
                            $sUploaded = $req->profileImage->move(base_path('profileImages'), $imageName);
                            
                            if( $sUploaded){
                                $sCust->cust_profile_pic = $imageName;
                            }
                            
                        }

                        $sResult  = $sCust->update() ;

                        if($sResult ){
                            session(['customer_profile_pic' =>  $imageName ]) ;
                            return response()->json(['status'=> true]) ;
                        }else{
                            return response()->json(['status'=> true]) ;
                        }

                    }catch(Exception $e){
                        session(['errorRegistraion' => config('workflow.E2')]) ;
                       ErrorLogger::logError($e->getMessage());
                       return redirect()->back() ;
                   }
    }

    //! change customer email
    public function changeCustomerEmail(Request $req){
        try{

            $sOtp  = random_int(100000,999999) ;
            $sOtpExpiryTime = time()+ 4*60  ;
            $sEmail  = $req->email ;
            
            $sCustMainEmail  = AuthenticationCustModel::where('cust_email_id' , $sEmail)->first() ;
          
            if( $sCustMainEmail !== null &&  $sCustMainEmail->cust_id){
                return response()->json(['status' => false , 'code' => 'Email Already Existed!!' ]) ;
            }else{

                $sResult =  DB::table('customer_email_change_otp')->insert([
                    'cust_id' => session('customer_id') ,
                    'cust_change_email_id' => $sEmail ,
                    'otp_temp' => $sOtp ,
                    'otp_expired_time' => $sOtpExpiryTime,
                    'cust_is_otp_verified_change' => '0',
                    'deleted' => '0',
                ]);

                if($sResult){
                
                    Mail::to($sEmail)->send(new customerOtpRegisterMail($sOtp)) ;

                    return response()->json(['status' => true  , 'code' => 'OTP Send ']) ;
                }
            }
            
        }catch(Exception $e){
            echo $e->getMessage();die;
            session(['errorRegistraion' => config('workflow.E2')]) ;
           ErrorLogger::logError($e->getMessage());
           return redirect()->back() ;
       }
    }
    

    //! verify change email
    public function changeEmailCustOTP (Request $req){
        try{
            $sOtp = $req->otp ;
            $sOtpRecord = DB::table('customer_email_change_otp')
                ->where('cust_id', session('customer_id'))
                ->where('cust_is_otp_verified_change', '0')
                ->where('deleted', '0')
                ->first();
                

            if($sOtp == $sOtpRecord-> otp_temp  ){
                if($sOtpRecord->otp_expired_time  >= time()){

                   $sUpdated = DB::table('customer_email_change_otp')
                     ->where('cust_id', session('customer_id'))
                     ->where('cust_is_otp_verified_change', '0')
                     ->where('deleted', '0')
                     ->update(['deleted' => '1' , 'cust_is_otp_verified_change' => '1' ]);

                     //! now update main table email

                     $sUpdateMainEmail =  AuthenticationCustModel::where('cust_id' ,session('customer_id'))->first() ;

                     $sUpdateMainEmail->cust_email_id = $sOtpRecord->cust_change_email_id  ;

                     $sUpdatedMain  = $sUpdateMainEmail->update() ;
                     
                     if($sUpdatedMain){
                        return response()->json(['status' => true , 'code' => 'Email Changed Successfully .']) ; 
                     }

                       //! flush all sessions data
                      // session()->forget('user_id');
                     // session()->flush() ;
                    // return redirect()->back()->with("error",'OTP Expired');
                   // return response()->json(['success' => 'OTP Verified Successfully']) ; 
                    
                }else{
                    return response()->json(['error' => 'OTP Expired']) ; 
                }
            }else{
                return response()->json(['error' => 'Invalid OTP']) ; 
            }
            
        }catch(Exception $e){
            session(['errorRegistraion' => config('workflow.E2')]) ;
           ErrorLogger::logError($e->getMessage());
           return redirect()->back() ;
       }
        
    }

    //! validate old cust password

    public function validateCustomerOldPassword(Request $req){

        try{
            $sPass = $req->oldpass ;
            $sEncrypotedPass = base64_decode($sPass) ;

            $sCust =  AuthenticationCustModel::where('cust_id',session('customer_id'))->first() ;

          
            if(Hash::check(trim($sEncrypotedPass) ,$sCust->cust_password)){
                
                return response()->json(['status' => true , 'isverified' => true]) ; 
                
            }else{
                return response()->json(['status' => true , 'isverified' =>false  ]) ; 
            }

        }catch(Exception $e){

           session(['errorRegistraion' => config('workflow.E2')]) ;
           ErrorLogger::logError($e->getMessage());
           return response()->json(['status' => false , 'isverified' =>false , 'error' => config('workflow.E2')]) ; 
       }
    
    }
    //! change old cust password

    public function changeCustomerpasswordRequest(Request $req){

        try{
            $sPass = $req->passchange ;
            $sEncrypotedPass = base64_decode($sPass) ;


            $sCust =  AuthenticationCustModel::where('cust_id',session('customer_id'))->update([
                'cust_password' => Hash::make($sEncrypotedPass), 
            ]);

          
            if($sCust){
            
                return response()->json(['status' => true , 'ischanged' => true]) ; 
                
            }else{
                return response()->json(['status' => true , 'ischanged' =>false  ]) ; 
            }

        }catch(Exception $e){

           session(['errorRegistraion' => config('workflow.E2')]) ;
           ErrorLogger::logError($e->getMessage());
           return response()->json(['status' => false , 'ischanged' =>false , 'error' => config('workflow.E2')]) ; 
       }
    
    }
    
} 