<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\RestaurantUserModel;
use App\Models\UsersRolesModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RestaurantUserController extends Controller
{

    protected $sRestUser = 'fuud_restaurant_users' ;

    public function openRestauratnUserPage(){
        return view('add_restUser') ;
    }

    //! fetch all the user types
    public function fetchUserTypeRoles(){

        try{
            $sUserTypes =  UsersRolesModel::whereNotIn('id', [1])->get();
            
            if($sUserTypes){
                return response()->json(['status' => true , 'data' =>   $sUserTypes ]) ;
            }else{
                return response()->json(['status' => false ,'error' => config('workflow.E1') ]) ;
            }

            

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
        }
        
        
    }

    //! register rest user data 

    public function registerRestUserData(Request $req){
        
        try{

            $sValidatedData = $req->validate([
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_phone' => 'required|string|max:20',
                'user_email' => 'required|email|unique:fuud_restaurant_users,user_email',
                'user_password' => 'required|string',
                'user_rest_mapping.*' => 'integer',
                'user_type' => 'required|integer',
                'parent_id' =>  'required|integer',
                'user_bio'  => 'nullable|string' ,
            ]);
        
            $sValidatedData['user_bio'] =  $sValidatedData['user_bio']  ?  $sValidatedData['user_bio']  : "N/A" ;

            $sValidatedData['user_password'] = Hash::make($sValidatedData['user_password']);
            $sValidatedData['user_rest_mapping'] = implode(',' , $sValidatedData['user_rest_mapping']) ;

            $sRestNames = explode(',',$sValidatedData['user_rest_mapping'] ) ;
            $sRestNames = DB::table('restaurants')->whereIn('id', $sRestNames )->select('name')->pluck('name')->toArray();
            $sValidatedData['user_rest_name']  = implode(',', $sRestNames) ;

            $sRestUsers = RestaurantUserModel::create($sValidatedData) ;
            
            if($sRestUsers){
                       session(['msg' => config('workflow.S1')]);
                       return redirect()->back() ;
            }else{
                    session(['msg' => config('workflow.E1')]);
                    return redirect()->back() ;

            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            session(['msg' => config('workflow.E2')]);
        }
    }

    //! view 
    public function viewRestaurantUsers(){
        return view('view_restUsers') ;
    }

    //! fetch user
    public function fetchRestuserList(){
            try{
                $sUers = RestaurantUserModel::leftJoin("fuud_user_roles as role" ,'role.id' , '=' , 'fuud_restaurant_users.user_type')
                ->where('fuud_restaurant_users.parent_id' ,session('customer_id'))
                ->select('fuud_restaurant_users.*'  , 'role.type')
                ->get() ;

                
            if($sUers){
                return response()->json(['status' => false ,'data' => $sUers ]) ;
            }else{
                return response()->json(['status' => false ,'error' => config('workflow.E1') ]) ;
            }


            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'error' => config('workflow.E2') ]) ;
            }

    }


    //! remove the restaurant user Data
    public function removeRestUSerData(Request $req){

        try{
            $userId = $req->userId ;
            $sRestuserData = RestaurantUserModel::where('id', $userId)->where('parent_id' , session('customer_id'))->delete() ;

                
            if($sRestuserData){
                return response()->json(['status' => true  ]) ;
            }else{
                return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
            }
        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
        }
    }
    
    //! update restaurant user
    public function updateRestaurantUser(Request $req){
            try{
                $sId = $req->query('userId') ;
                        $sUser =   RestaurantUserModel::leftJoin("fuud_user_roles as role" ,'role.id' , '=' , 'fuud_restaurant_users.user_type')
                                    ->where('fuud_restaurant_users.parent_id' ,session('customer_id'))
                                    ->where('fuud_restaurant_users.id' , $sId )
                                    ->select('fuud_restaurant_users.*'  , 'role.type')
                                    ->get() ;

                  
                return view('update_restUser' ,['data' => $sUser]) ;

                
            }catch(Exception $e){
                
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
            }
    }


    //! modify rest user
    public function modifyRestaurantUser(Request $req){
        try{
                
           //   dd($req->all()) ;

            $sUserId = $req->user_id ;
        

            $sValidatedData = $req->validate([
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_phone' => 'required|string|max:20',
                'user_email' => 'required|email',
               
                'user_rest_mapping.*' => 'integer',
                'user_type' => 'required|integer',
                'parent_id' =>  'required|integer',
                'user_bio' => 'nullable|string' ,

            ]);
            
            $sValidatedData['user_bio'] =  $sValidatedData['user_bio']  ?  $sValidatedData['user_bio']  : "N/A" ;
           
            $sValidatedData['user_rest_mapping'] = implode(',' , $sValidatedData['user_rest_mapping']) ;

            $sRestNames = explode(',',$sValidatedData['user_rest_mapping'] ) ;
            $sRestNames = DB::table('restaurants')->whereIn('id', $sRestNames )->select('name')->pluck('name')->toArray();
            $sValidatedData['user_rest_name']  = implode(',', $sRestNames) ;

 

            $sRestUsers = RestaurantUserModel::where('id' , $sUserId)->get();

            $Result = '' ;
            foreach($sRestUsers as $sRestUsers){

            $sRestUsers->user_first_name =  $sValidatedData['user_first_name']  ;
            $sRestUsers->user_last_name =  $sValidatedData['user_last_name']  ;
            $sRestUsers->user_phone =  $sValidatedData['user_phone']  ;
            $sRestUsers->user_email =  $sValidatedData['user_email']  ;
            $sRestUsers->user_rest_mapping 	 =  $sValidatedData['user_rest_mapping']  ;
            $sRestUsers->user_rest_name  =  $sValidatedData['user_rest_name']  ;
            $sRestUsers->user_type  =  $sValidatedData['user_type']  ;
            $sRestUsers->parent_id =  $sValidatedData['parent_id']  ;
            $sRestUsers->user_bio =  $sValidatedData['user_bio']  ;
            $Result = $sRestUsers->update() ;

            }

            
            if($Result){
                       session(['msg' => config('workflow.S2')]);
                       return redirect()->back() ;
            }else{
                    session(['msg' => config('workflow.E1')]);
                    return redirect()->back() ;
            }

                
        }catch(Exception $e){
                    echo $e->getMessage();die;
            ErrorLogger::logError($e->getMessage());
            session(['msg' => config('workflow.E2')]);
            return redirect()->back() ;
        }
    }


    //! updation of the account for user starts here

    //! open the account
    public function openUserAccountDetails(Request $req){
        try{
            $sCustUser = RestaurantUserModel::where('id' ,session('customer_id'))->get();

            
            return view('user_account_details' , ['data' =>  $sCustUser]) ;
          }catch(Exception $e){
              session(['errorRegistraion' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return redirect()->back() ;
         }

    }


    //! update self profile
    public function modifyRestUserSelfDetails(Request $req){
        try{

            $sUserId = session('customer_id') ;
            $sCust =  RestaurantUserModel::where('id' , $sUserId )->first();

            $sCust->user_first_name = $req->user_first_name ;
            $sCust->user_last_name = $req->user_last_name ;
            $sCust->user_phone = $req->user_phone ;
            $sCust->user_bio = $req->user_bio ;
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


        //! validate old cust password

        public function validateUserOldPassword(Request $req){

            try{
                $sPass = $req->oldpass ;
                $sEncrypotedPass = base64_decode($sPass) ;
             
    
                $sUser =  RestaurantUserModel::where('id',session('customer_id'))->first() ;
    
              
                if(Hash::check(trim($sEncrypotedPass) ,$sUser->user_password)){
                    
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
    
        public function changeUserpasswordRequest(Request $req){
    
            try{
                $sPass = $req->passchange ;
                $sEncrypotedPass = base64_decode($sPass) ;
    
    
                $sUser =  RestaurantUserModel::where('id',session('customer_id'))->update([
                    'user_password' => Hash::make($sEncrypotedPass), 
                ]);
    
              
                if($sUser){
                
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


            //! change profile image
    public function changeUserProfileImage(Request $req){

        try{
                        $sUser =  RestaurantUserModel::where('id' ,session('customer_id'))->first();
                        
                        $imageName = '' ;
                        
                        if ($req->file('profileImage')) {
                            
                            $imageName = time()."_". $req->file('profileImage')->getClientOriginalName() ;
                            
                            $sUploaded = $req->profileImage->move(base_path('profileImages'), $imageName);
                            
                            if( $sUploaded){
                                $sUser->user_profile_pic = $imageName;
                            }
                            
                        }else{
                            dd("Firest ") ;
                        }

                        $sResult  = $sUser->update() ;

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



}