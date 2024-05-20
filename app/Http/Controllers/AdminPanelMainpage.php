<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\BookingManagemnetModel;
use App\Models\RegistrationUserModel;
use App\Models\RestaurantManagementModel;
use Carbon\Carbon;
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

            //! todays bookings for the Guests Here

            $sTotalBookingToday  = 0 ;
                if(session('parent_id') !== null && session('parent_id')){
                  
                    $sTotalBookingToday = DB::table("{$this->sBooking} as book")
                                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id')
                                        ->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')
                                        
                                        ->leftJoin('fuud_restaurant_users as ru', function($join) {
                                            $join->whereRaw('FIND_IN_SET(user.rest_id, ru.user_rest_mapping)');
                                        })

                                        // ->where('rest.added_by', session('parent_id'))
                                        ->where('ru.id', session('customer_id'))
                                        ->whereBetween('book.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])
                                        ->count();
                
                    }else{

                        $sResultBooking = DB::table("{$this->sBooking} as book")
                            ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id');
                            
                            if (session('customer_type') === 2) {
                                $sResultBooking->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')
                                    ->where('rest.added_by', session('customer_id'));
                            }
                            $sTotalBookingToday  =  $sResultBooking->whereBetween('book.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]) 
                                ->count() ;  

                    }

            array_push($sPanelInfo , array('totalBooktoday' => $sTotalBookingToday)) ;
                


            //!====== todays guest for the today 
            $sTotalGuestToday = 0 ;

            if(session('parent_id') !== null && session('parent_id')){

                        $sTotalGuestToday = DB::table('fuud_registered_users as user')
                                            ->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')

                                            ->leftJoin('fuud_restaurant_users as ru', function($join) {
                                                $join->whereRaw('FIND_IN_SET(user.rest_id, ru.user_rest_mapping)');
                                            })
                                                
                                            ->where('ru.id', session('customer_id'))
                                            ->whereBetween('user.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])
                                            ->count() ;
                     
                }else{
                    

                        $sResultBooking = DB::table("fuud_registered_users as users") ;
                        
                        if (session('customer_type') === 2) {
                            $sResultBooking->leftJoin('restaurants as rest', 'rest.id', '=', 'users.rest_id')
                                ->where('rest.added_by', session('customer_id'));
                        }

                        $sTotalBookingToday  =  $sResultBooking->whereBetween('users.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]) 
                            ->count() ;  
                   
                }
                
            array_push($sPanelInfo , array('totalGuestToday' => $sTotalGuestToday)) ;


            return view('index',['panelData' => $sPanelInfo ]) ;
                
        }catch(Exception $e){
            echo  $e->getMessage() ;die;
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


                //! past month visits here
                $sPastMonthVisits = '' ;
                
                $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth()->toDateString() . ' 00:00:00';
                $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString() . ' 23:59:59';



                if(session('parent_id') !== null &&  session('parent_id') ){

                    
                    $sPastMonthVisits =  DB::table("{$this->sBooking} as book")
                                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id') 
                                        ->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')
                                        
                                        ->leftJoin('fuud_restaurant_users as ru', function($join) {
                                            $join->whereRaw('FIND_IN_SET(user.rest_id, ru.user_rest_mapping)');
                                        })
                                        
                                        
                                        ->where('ru.id', session('customer_id'))
                                        ->whereBetween('user.created_at', [$startOfLastMonth, $endOfLastMonth])
                                        ->count() ;
                        
                }else{
                
                    $sPatVisit   =  DB::table("{$this->sBooking} as book")
                                                ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id') ;


                                                if (session('customer_type') === 2) {
                                                    $sPatVisit->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')
                                                        ->where('rest.added_by', session('customer_id'));
                                                }


                    

                    $sPastMonthVisits  = $sPatVisit->whereBetween('user.created_at', [$startOfLastMonth, $endOfLastMonth])
                                        ->count() ; 
                }

                //!======== current month visits here
                

                $sCurrMonthVisits = '' ;
                $startOfCurrentMonth = Carbon::now()->startOfMonth()->toDateString() . ' 00:00:00';
                $endOfCurrentMonth = Carbon::now()->endOfMonth()->toDateString() . ' 23:59:59';


                if(session('parent_id') !== null &&  session('parent_id') ){

                    $sCurrMonthVisits = DB::table("{$this->sBooking} as book")
                                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id')
                                        ->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')
                                    
                                        ->leftJoin('fuud_restaurant_users as ru', function($join) {
                                            $join->whereRaw('FIND_IN_SET(user.rest_id, ru.user_rest_mapping)');
                                        })

                                        ->where('ru.id', session('customer_id'))
                                        ->whereBetween('user.created_at', [$startOfCurrentMonth, $endOfCurrentMonth])
                                        ->count();
                
                }else{

                        $sCurrVisit   = DB::table("{$this->sBooking} as book")
                                        ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id') ;


                                        if (session('customer_type') === 2) {
                                            $sCurrVisit->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')
                                                ->where('rest.added_by', session('customer_id'));
                                        }


                        $sCurrMonthVisits  = $sCurrVisit->whereBetween('user.created_at', [$startOfCurrentMonth, $endOfCurrentMonth])
                                            ->count() ;         
                }



                if(true)   {              
                    return response()->json(['status' => true ,'PastMonthVists' =>  $sPastMonthVisits , 'CurrMonthVists' =>  $sCurrMonthVisits]) ;
                }else{
                    return response()->json(['status' => false ,'PastMonthVists' =>  0 , 'CurrMonthVists' =>  0 ]) ;
                }
            }catch(Exception $e){
                echo $e->getMessage();die;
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
                            $visitsData  = DB::table("{$this->sBooking} as book")
                                            ->select(DB::raw('DAY(book.created_at) as day'), DB::raw('COUNT(*) as visit_count'))
                                            ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'book.user_id')
                                            ->leftJoin('restaurants as rest', 'rest.id', '=', 'user.rest_id')

                                            ->leftJoin('fuud_restaurant_users as ru', function($join) {
                                                $join->whereRaw('FIND_IN_SET(user.rest_id, ru.user_rest_mapping)');
                                            })

                                            ->where('ru.id', session('customer_id'))
                                            ->whereMonth('book.created_at', $currentMonth)
                                            ->whereYear('book.created_at', $currentYear)
                                            ->groupBy(DB::raw('DAY(book.created_at)'))
                                            ->pluck('visit_count', 'day')
                                            ->toArray();

                        }else{


                            $sVsData = DB::table("{$this->sBooking} as book")
                                       ->leftJoin('fuud_registered_users as restuser', 'book.user_id', '=', 'restuser.reg_user_id');
                        
                        if (session('customer_type') === 2) {
                            $sVsData->leftJoin('restaurants as rest', 'rest.id', '=', 'restuser.rest_id')
                                ->where('rest.added_by', session('customer_id'));
                        }
                        
                        $visitsData = $sVsData
                                    ->select(DB::raw('DAY(book.created_at) as day'), DB::raw('COUNT(*) as visit_count'))
                                    ->whereMonth('book.created_at', $currentMonth)
                                    ->whereYear('book.created_at', $currentYear)
                                    ->groupBy(DB::raw('DAY(book.created_at)'))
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