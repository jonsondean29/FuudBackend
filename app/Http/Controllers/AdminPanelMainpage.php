<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\BookingManagemnetModel;
use App\Models\RegistrationUserModel;
use App\Models\RestaurantManagementModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\DB;

class AdminPanelMainpage extends Controller
{

    protected $sBooking = 'fuud_booking_management' ;
    // protected $sBooking = 'fuud_booking_management' ;
    public function admiPanelMainPage(){


        $sPanelInfo = [] ;
        try{
            $sToday = SupportCarbon::today();
            
            // $sTotalRests = RestaurantManagementModel::where('added_by' , session('customer_id'))->count() ;
            // $sTotalRests = RestaurantManagementModel::where(function($query) {
            //                                 $query->where('added_by', session('customer_id'))
            //                                 ->orWhere('added_by', session('parent_id'));
            //                         })
            //                         ->count();

                                // dd($sTotalRests) ;
            // array_push($sPanelInfo , array('totalRest' => $sTotalRests)) ;




            // $sOverallBook = BookingManagemnetModel::where(function($query) {
            //     $query->where('added_by', session('customer_id'))
            //     ->orWhere('added_by', session('parent_id'));
            //     })
            //     ->count();

            // array_push($sPanelInfo , array('overallBooking' => $sOverallBook)) ;
            


            //! overall stats
            // $sOverallGuest = RegistrationUserModel::where(function($query) {
            //                     $query->where('added_by', session('customer_id'))
            //                     ->orWhere('added_by', session('parent_id'));
            //             })
            //             ->count();
            // array_push($sPanelInfo , array('overallGuests' => $sOverallGuest)) ;

            $sTotalBookingToday  = '' ;
                if(session('parent_id') !== null && session('parent_id')){
                        $sTotalBookingToday = DB::table("{$this->sBooking} as rest")
                                ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id') 
                                ->where('rest.added_by', session('customer_id'))
                                ->whereBetween('rest.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]) 
                                ->count() ;
                    }else{


                        
                        $sResultBooking = DB::table("{$this->sBooking} as rest")
                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id') 
                        ->leftJoin('fuud_restaurant_users as resUser', 'resUser.id', '=', 'rest.added_by') ;

                        if(session('customer_type') !== 1){
                            $sTotalBookingToday =   $sResultBooking               
                            ->where(function($query) {
                                        $query->where('resUser.parent_id', session('customer_id'))
                                        ->orWhere('rest.added_by', session('parent_id'));
                                    });
                        }

                      $sTotalBookingToday  =  $sResultBooking->whereBetween('rest.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]) 
                        ->count() ;  
                        
                         // ->where('resUser.parent_id' , session('customer_id'))
                        // dd($sTotalBookingToday->toSql()) ;
                    }

            array_push($sPanelInfo , array('totalBooktoday' => $sTotalBookingToday)) ;


            //! todays guest for the today 
            $sTotalGuestToday = '' ;
            if(session('parent_id') !== null && session('parent_id')){
                        $sTotalGuestToday = RegistrationUserModel::where('added_by', session('customer_id'))
                        ->whereBetween('created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])->count() ;
                }else{
                    
                    $sTotalGuestToday = RegistrationUserModel::leftJoin('fuud_restaurant_users as resUser', 'resUser.id', '=', 'fuud_registered_users.added_by')
                    ->where(function($query) {
                        $query->where('fuud_registered_users.added_by', session('customer_id'))
                        ->orWhere('resUser.parent_id', session('customer_id'));
                    }) 
                    ->whereBetween('fuud_registered_users.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])
                   ->count() ;
                   
                }
                
            array_push($sPanelInfo , array('totalGuestToday' => $sTotalGuestToday)) ;

            // dd($sPanelInfo);

            return view('index',['panelData' => $sPanelInfo ]) ;
                
        }catch(Exception $e){

            session(['msg' => "{{config('workflow.E2}}" ]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
        }
    
        
    }        


        //! get total visits in months
        public function getTotalVistsMonths(Request $req){
            try{

                $sCurrMontFirst  = strtotime($req->curentMothfirst) ; 
                $sCurrMontLast  = strtotime($req->curentMothlast) ; 
                $sPastMontFirst  = strtotime($req->lastMothfirst) ; 
                $sPastMontLast  =  strtotime($req->lastMothlast) ; 


             
                // $sPastMonthVisits = DB::table('restaurant_business_hours as rest')
                //                     ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                //                    // ->where('rest.added_by' , session('customer_id'))
                //                     ->where(function($query) {
                //                         $query->where('rest.added_by', session('customer_id'))
                //                             ->orWhere('rest.added_by', session('parent_id'));
                //                     })
                //                     ->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sPastMontFirst) )
                //                     ->where('rest.created_at' , '<=',date('Y-m-d 00:00:00', $sPastMontLast) )
                //                     ->count() ;
                
                //! past month visits here
                $sPastMonthVisits = '' ;
                if(session('parent_id') !== null &&  session('parent_id') ){
                    
                        $sPastMonthVisits = DB::table("{$this->sBooking} as rest")
                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                        ->where('rest.added_by' , session('customer_id'))
                        ->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sPastMontFirst) )
                        ->where('rest.created_at' , '<=',date('Y-m-d 23:59:59', $sPastMontLast) )
                        ->count() ;
                }else{
                
                    $sPastMonthVisits = DB::table("{$this->sBooking} as rest")
                                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                                        ->leftJoin('fuud_restaurant_users as resUser', 'resUser.id', '=', 'user.added_by')
                    
                                        ->where(function($query) {
                                                    $query->where('resUser.parent_id', session('customer_id'))
                                                    ->orWhere('rest.added_by', session('customer_id'));
                                                })
                                             // ->leftJoin('fuud_restaurant_users as restuser', 'restuser.id', '=', 'rest.added_by')
                                             // ->where(function($query) {
                                             //     $query->where('rest.added_by', session('customer_id'))
                                             //           ->orWhere('restuser.parent_id', session('customer_id'));
                                             // })
                                        ->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sPastMontFirst) )
                                        ->where('rest.created_at' , '<=',date('Y-m-d 23:59:59', $sPastMontLast) )
                                        ->count() ;
                }

                //! current month visits here
                $sCurrMonthVisits = '' ;
                if(session('parent_id') !== null &&  session('parent_id') ){
                    $sCurrMonthVisits = DB::table("{$this->sBooking} as rest")
                                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                                        ->where('rest.added_by' , session('customer_id'))
                                        ->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sCurrMontFirst) )
                                        ->where('rest.created_at' , '<=',date('Y-m-d 23:59:59', $sCurrMontLast) )
                                        ->count() ;
                }else{
                    // $sCurrMonthVisits = DB::table("{$this->sBooking} as rest")
                    // ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                    // // ->where(function($query) {
                    // //     $query->where('rest.added_by', session('customer_id'))
                    // //         ->orWhere('rest.added_by', session('parent_id'));
                    // // })
                    // ->where('rest.added_by', session('customer_id'))
                    // ->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sCurrMontFirst) )
                    // ->where('rest.created_at' , '<=',date('Y-m-d 23:59:59', $sCurrMontLast) )
                    // ->count() ;
                    
                    $sCurrMonthVisits = DB::table("{$this->sBooking} as rest")
                    ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                    ->leftJoin('fuud_restaurant_users as resUser', 'resUser.id', '=', 'rest.added_by')

                    ->where(function($query) {
                                $query->where('resUser.parent_id', session('customer_id'))
                                ->orWhere('rest.added_by', session('customer_id'));
                            })
                   // ->where('rest.added_by', session('customer_id'))
                    ->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sCurrMontFirst) )
                    ->where('rest.created_at' , '<=',date('Y-m-d 23:59:59', $sCurrMontLast) )
                    ->count() ;
                }



                if(true)   {              
                    return response()->json(['status' => true ,'PastMonthVists' =>  $sPastMonthVisits , 'CurrMonthVists' =>  $sCurrMonthVisits]) ;
                }else{
                    return response()->json(['status' => false ,'PastMonthVists' =>  0 , 'CurrMonthVists' =>  0 ]) ;
                }
            }catch(Exception $e){

              //  session(['msg' => "{{config('workflow.E2}}" ]) ;
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'PastMonthVists' =>  0 , 'CurrMonthVists' =>  0 ]) ;
             }

        }
        

        //! get vists for current month all days
        public function getVistsCurrentMonths(){

            try{

                        //! Get current month and year
                        $currentMonth = date('m');
                        $currentYear = date('Y');

                        //! Get the number of days in the current month
                        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);

                        //! Initialize an array with all days of the month
                        $daysArray = range(1, $daysInMonth);
                   

                        $visitsData = '' ;

                        if(session('parent_id') !== null &&  session('parent_id') ){
                            $visitsData  = DB::table("{$this->sBooking} as rest")
                                    ->select(DB::raw('DAY(created_at) as day'), DB::raw('COUNT(*) as visit_count'))
                                    ->where('added_by',session('customer_id')) 
                                    ->whereMonth('created_at', $currentMonth)
                                    ->whereYear('created_at', $currentYear)
                                    ->groupBy(DB::raw('DAY(created_at)'))
                                    ->pluck('visit_count', 'day')

                                    ->toArray();
                        }else{
                            // $visitsData  = DB::table("{$this->sBooking} as rest")
                            // ->select(DB::raw('DAY(created_at) as day'), DB::raw('COUNT(*) as visit_count'))
                            // ->where(function($query) {
                            //     $query->where('added_by', session('customer_id'))
                            //         ->orWhere('added_by', session('parent_id'));
                            // })
                            // ->whereMonth('created_at', $currentMonth)
                            // ->whereYear('created_at', $currentYear)
                            // ->groupBy(DB::raw('DAY(created_at)'))
                            // ->pluck('visit_count', 'day')
                            // ->toArray();

                            $visitsData  = DB::table("{$this->sBooking} as rest")
                            ->leftJoin('fuud_restaurant_users as restuser', 'restuser.id', '=', 'rest.added_by')
                            ->select(DB::raw('DAY(rest.created_at) as day'), 
                                     DB::raw('COUNT(*) as visit_count'))
                            ->where(function($query) {
                                $query->where('rest.added_by', session('customer_id'))
                                      ->orWhere('restuser.parent_id', session('customer_id'));
                            })
                            ->whereMonth('rest.created_at', $currentMonth)
                            ->whereYear('rest.created_at', $currentYear)
                            ->groupBy(DB::raw('DAY(rest.created_at)'))
                            ->pluck('visit_count', 'day')
                            ->toArray();
                        

                        }

                        //! Formatting data and setting all days here 
                        $visitsDataFilled = [];
                        foreach ($daysArray as $day) {
                            $visitsDataFilled[$day] = isset($visitsData[$day]) ? $visitsData[$day] : 0;
                        }
                        
                        if($visitsDataFilled)   {   
                                    
                
                            return response()->json(['status' => true ,'currMonthDayWise' =>  $visitsDataFilled ]) ;
                        }else{
                            return response()->json(['status' => true ,'currMonthDayWise' =>  [] ]) ;
                        }

                        
                        
                    }catch(Exception $e){
                        
                        ErrorLogger::logError($e->getMessage());
                        return response()->json(['status' => false , 'currMonthDayWise' =>  []]) ;
                    }

        }
}   