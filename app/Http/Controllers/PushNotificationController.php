<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Mail\Notificationmail;
use App\Models\AuthenticationCustModel;
use App\Models\CountriesModel;
use App\Models\PushNotificationModel;
use App\Models\RegistrationUserModel;
use Exception;
use Illuminate\Auth\Middleware\AuthenticateWithBasicAuth;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PushNotificationController extends Controller implements ShouldQueue 
{

        public function openNewNotification(){
            return view('open_new_pushNotification') ;
        }

        //! get and store the token
        public function getFCMNotificationToken(Request $req){

                try{

                    $sFlag =  false ;
                    $user = AuthenticationCustModel::where('cust_id', session('customer_id'))->first();
                    $user->device_token = $req->token;
                    $sInsertedId =  $user->save();

                    if($sInsertedId){
                        $sFlag = true ; 
                    }

                                        
                    if($sFlag){
                        return true ;
                    }else{
                        return false ;
                    }

                    // $sStoreToken  = AuthenticationCustModel::where('cust_id' , session('customer_id') )->pluck('deveice_token'); ;

                    // $sStoreToken =   RegistrationUserModel::select('reg_user_email')->distinct()->pluck('reg_user_email');
                     


                    // dd($sStoreToken) ;
                    

                    // Store the device token for each user
                    // foreach ($sStoreToken as $data) {

                    // }


                        // $emails = $sStoreToken; 
                        // $token = $req->token;

                        // // Update all users in batch
                        // RegistrationUserModel::whereIn('reg_user_email', $emails)
                        //     ->update(['device_token' => $token]);

                        // // Check if any rows were affected
                        // $affectedRows = RegistrationUserModel::whereIn('reg_user_email', $emails)->count();
                        // if ($affectedRows > 0) {
                        //     $sFlag = true;
                        // }




                }catch(Exception $e){

                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;
                  }
        }


        //! send the push notification to selected users
        public function sendPushNotificationToSelected(Request $req){
            $url = 'https://fcm.googleapis.com/fcm/send';
            $sGetSendButtonType = $req->sendbuttonType ;



            $sGetSelected = $req->user_id ?  $req->user_id : [] ;
            $sGetuserIDs = '' ;
            $sCountrId = isset($req->country) ? (int)$req->country : 0 ;

            if(count($sGetSelected) > 0){
                $sGetuserIDs = implode(',' , $sGetSelected) ;
            }

            // $FcmToken = User::whereNotNull('device_token')->pluck('device_token')->all();
            $serverKey = 'AAAAX_aXFZs:APA91bFwa-QdgZYqdjPytiJb3z6410N1yhgNqoLt4hUyC9FsjvoQasbB71F6vs1cRrcqzTAVPgUBn7PM8hcqb6iTVIR3NMPsa37iwqyH-DfRkVlVTiidmkEB95Akhjt-FooyLjNV7F0t'; 
            
            // Fetch the FCM token (assuming it's the same for all users)
            $token = AuthenticationCustModel::where('cust_id', session('customer_id'))->whereNotNull('device_token')->pluck('device_token')->all();

            
            if(count($sGetSelected) > 0 && $sGetuserIDs != '' && !isset($req->markAllRegisterUserCheck)){
                $sGetAllRegisterMails = RegistrationUserModel::whereIn('reg_user_id' , [$sGetuserIDs])->pluck('reg_user_email')->all();
                Mail::bcc($sGetAllRegisterMails)->send(new Notificationmail($req->msg_body  , $req->msg_title));
            }else{



                if($sCountrId > 0){
                      $sGetCountry = CountriesModel::where('id' , $sCountrId)->select('country_name')->first() ;
                      $sGetAllRegisterMails = RegistrationUserModel::whereRaw('LOWER(country) = ? ',[strtolower($sGetCountry->country_name)])
                                             ->select('reg_user_email')->distinct()->pluck('reg_user_email')->all();
                    // dd($sGetAllRegisterMails) ;

                      Mail::bcc($sGetAllRegisterMails)->send(new Notificationmail($req->msg_body  , $req->msg_title));
             
                }

                
            }

           
            
            $data = [
                "registration_ids" => $token,
                "notification" => [
                    "title" => $req->msg_title,
                    "body" => $req->msg_body,  
                ]
            ];
            
            $encodedData = json_encode($data);
            
            $headers = [
                'Authorization:key=' . $serverKey,
                'Content-Type: application/json',
            ];
            
            $ch = curl_init();
            
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
            
            $result = curl_exec($ch);
            if ($result === FALSE) {
                die('Curl failed: ' . curl_error($ch));
            }
            
            curl_close($ch);

            if( (int)$sGetSendButtonType === 2){

                //! store the notification send here 
                $sStorePush  = new PushNotificationModel() ;
                $sStorePush->msg_title = $req->msg_title ;
                $sStorePush->msg_body = $req->msg_body ;


                $sGetCountry = CountriesModel::where('id' , $sCountrId)->select('country_name')->first() ;
                $sStorePush->country = $sGetCountry->country_name  ;

                // dd($sGetCountry);
                
               
                // $sStorePush->users_id = session('customer_id') ;
                if($sGetuserIDs != ''){
                    $sStorePush->user_type_selected = '1' ;
                    $sStorePush->users_id  = $sGetuserIDs ;
                }else{
                    $sStorePush->user_type_selected = '0' ;
                    $sStorePush->users_id  = NULL ;
                }

                $sStorePush->added_by_super = 1 ;
                $sStorePush->added_by = session('customer_id') ;
                $sStorePush->sent_ip_addr =$req->ip() ;

                $sResult = $sStorePush->Save()   ; 
                

                if($sResult){
                    
                    return $result ;
                }else{
                    return false ;
                }
            }

            return  true  ;


            // ['msg_title' , 'msg_body' , 'user_type_selected' , 'users_id' , 'users_id' , 'added_by_super' ,'added_by','sent_ip_addr'] ;
            

        }

        public function viewAddedNotificationList(){
            return view('view_save_notification') ;
        }
        

        public function fetchAddedNotificationList(Request $req){

            try{
                $sCountryName =  isset($req->countryName)  ? $req->countryName :  0 ;

                $sGetCountry = CountriesModel::whereRaw('LOWER(short_name) = ?' , [strtolower($sCountryName)])->select('country_name')->first() ;

                $sGetAllNotifi = PushNotificationModel::query() ;



                if($sCountryName ){

                    $sGetAllNotifi->whereRaw("LOWER(country) = ?" , [strtolower($sGetCountry->country_name)]) ;
                }


                $sResult = $sGetAllNotifi->get() ;

                if($sGetAllNotifi){
                    return response()->json(['status' => true , 'data' => $sResult ]) ;
                }else{

                    return response()->json(['status' => false , 'msg' => config('workflow.E1') ]) ;
                }

              
                
            }catch(Exception $e){

                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;
              }

        }

        //! remove notification 
        public function removeAddedNotificationList(Request $req){
            try{

                $sGetAllNotifi = PushNotificationModel::where('id' , $req->id)->delete() ;

                if($sGetAllNotifi){
                    return response()->json(['status' => true , 'is_deleted' => true ]) ;
                }else{

                    return response()->json(['status' => false , 'msg' => config('workflow.E1') ]) ;
                }

              
                
            }catch(Exception $e){

                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;
              }

        }


        //! trigger push notification again 
        public function triggerNotificationAgain(Request $req){
            try{

                $sGetPushId =  (int)$req->id ;
                $sGetAllNotifi = PushNotificationModel::where('id' , $sGetPushId)->first() ;

                $sGetAllRegisterMails =  '' ;
               

                $sMsgTitle = $sGetAllNotifi->msg_title ;
                $sMsgBody = $sGetAllNotifi->msg_body ;

                if($sGetAllNotifi->user_type_selected == '1' &&  $sGetAllNotifi->user_type_selected != NULL && $sGetAllNotifi->user_type_selected != ''){
                    $sGetUserEmails = $sGetAllNotifi->users_id  ;

                    $sGetUserEmails = explode(',' , $sGetUserEmails)  ;

                    $sGetAllRegisterMails = RegistrationUserModel::whereIn('reg_user_id', $sGetUserEmails)->select('reg_user_email' ,'reg_user_id')->pluck('reg_user_email')->all();
                    Mail::bcc($sGetAllRegisterMails)->send(new Notificationmail($sMsgBody , $sMsgTitle));

                }else{
                    
                    $sCountry = $sGetAllNotifi->country ;
                    $sGetAllRegisterMails = RegistrationUserModel::whereRaw("LOWER(country)=? " , [strtolower($sCountry)])->select('reg_user_email')->distinct()->pluck('reg_user_email')->all();
                    Mail::bcc($sGetAllRegisterMails)->send(new Notificationmail($sMsgBody , $sMsgTitle));

                }


                if($sGetAllRegisterMails){
                    return response()->json(['status' => true , 'send_again' => true ]) ;
                }else{

                    return response()->json(['status' => false , 'msg' => config('workflow.E1') ]) ;
                }

              



            }catch(Exception $e){

                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;
            }

        }


              //! fetch alll user 
              public function fetchEndUSeruniqueEmails(Request $req){
                try{

                    $sCountrId = isset($req->country) ? (int)$req->country : 0 ;
                    $sGetCountryName = '' ;


                    if($sCountrId > 0){
                          $sGetCountryName = CountriesModel::where('id' , $sCountrId)->select('country_name')->first() ;
                 
                    }

                    if($sGetCountryName != ''){
                                        
                        $sEmails  =  RegistrationUserModel::whereRaw("LOWER(country) = ?" ,[strtolower($sGetCountryName->country_name)])
                                    ->select('reg_user_email')->distinct()->pluck('reg_user_email')->all();

                        // dd($sEmails);

                        $sGetUnique =  RegistrationUserModel::whereIn('reg_user_email' , $sEmails)->get() ;


                        if($sGetUnique){
                            return response()->json(['status' => true , 'data' => $sGetUnique ]) ;
                        }else{

                            return response()->json(['status' => false , 'msg' => config('workflow.E1') ]) ;
                        }

                    

                    }



                }catch(Exception $e){

                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false , 'msg' => config('workflow.E2') ]) ;
                }

              
        }


}
