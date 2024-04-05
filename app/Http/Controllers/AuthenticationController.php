<?php

namespace App\Http\Controllers;

use App\Mail\customerOtpRegisterMail;
use App\Models\AuthenticationCustModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Helpers\ErrorLogger ;
use App\Models\GetOtpModel;

class AuthenticationController extends Controller
{
    public function authLoginPage(){
        return view('Authentication.customer_login');
    }
    public function authRegistrationPage(){
        return view('Authentication.customer_new_registration') ;
    }

    public function registerCustomerData(Request $req){
        
        $sAddedon = date('Y-d-m h:i:s') ;
        $sDeleted =  0 ;
        $sOtp  = random_int(100000,999999) ;
        $sOtpExpiryTime = time()+ 4*60  ;

    // try and catch block 
            try{
            
              //! Submit the data recevied here
              $sCust = new AuthenticationCustModel() ;
              $sCust->cust_first_name  = $req->cust_first_name ;
              $sCust->cust_last_name  = $req->cust_last_name ;
              $sCust->cust_email_id  = $req->cust_email_id ;
              $sCust->cust_phone_no  = $req->cust_phone_no ;
              $sCust->cust_password  = $req->cust_password ;
              $sCust->deleted =    $sDeleted ;
              $sCust->added_on = $sAddedon ;
              $sCust->save();
            
               //! store the session id
               session(['customer_id'=> $sCust->cust_id]) ;
            
               //! insert data into otp table
               $sOtpModel = new GetOtpModel() ;
               $sOtpModel->create([
                  'cust_id' => $sCust->cust_id ,
                 'cust_otp_no' => $sOtp ,
                 'cust_otp_expiration_time' =>   $sOtpExpiryTime ,
                 'cust_is_otp_verified' => '0' ,
                 'deleted' => '0'
              ]);


              Mail::to($req->cust_email_id)->send(new customerOtpRegisterMail($sOtp)) ;
              return redirect()->route('customer.registration_otp')->with('success ','OTP Has been sent') ;

            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                exit ;
         }
        
    }

    public function customerOtpVerification(){
        if(!session('customer_id')){
           return abort(404) ;
        }
        return view('Authentication.customer_otp_verification') ;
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

        // fetch the user details according to the email id 
        $sVerifyCustomer = AuthenticationCustModel::where('cust_email_id',  "{$sEmailId}")->first();

        if($sVerifyCustomer){
            if($sVerifyCustomer->cust_password === trim($sPassword) ){

                //! creating customer session here on auth
                // customer id , customer name , customer email
                $sCustFullName = $sVerifyCustomer->cust_first_name ." ".  $sVerifyCustomer->cust_last_name  ;
                session(['customer_id'=> $sVerifyCustomer->cust_id , 'customer_name' => $sCustFullName ,
                 'customer_mail' => $sVerifyCustomer->cust_email_id ]) ;

                //! redirection after auth
                return  redirect()->route('customer.admin_panel') ;
            }else   return redirect()->back()->with('error', 'Incorrect Password' ) ;
        }else{
            // return response()->json(['error' => 'Incorrect Email Id']) ;
            return redirect()->back()->with('error', 'Incorrect Email Id' ) ;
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
    
}