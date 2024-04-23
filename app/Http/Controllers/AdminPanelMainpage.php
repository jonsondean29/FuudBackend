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
    public function admiPanelMainPage(){


        $sPanelInfo = [] ;
        try{
            $sToday = SupportCarbon::today();
            
            $sTotalRests = RestaurantManagementModel::where('added_by' , session('customer_id'))->count() ;
            array_push($sPanelInfo , array('totalRest' => $sTotalRests)) ;




            $sOverallBook = BookingManagemnetModel::where('added_by' , session('customer_id'))->count() ;
            array_push($sPanelInfo , array('overallBooking' => $sOverallBook)) ;
            
            $sTotalBookingToday = DB::table('restaurant_business_hours as rest')
                                ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id') 
                                ->where('rest.added_by' , session('customer_id'))
                                ->whereBetween('rest.created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])
                                ->count() ;
                                
            array_push($sPanelInfo , array('totalBooktoday' => $sTotalBookingToday)) ;


            //! overall stats

            $sOverallGuest = RegistrationUserModel::where('added_by' , session('customer_id'))->count() ;
            array_push($sPanelInfo , array('overallGuests' => $sOverallGuest)) ;

            $sTotalGuestToday = RegistrationUserModel::where('added_by' , session('customer_id'))
            ->whereBetween('created_at', [date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])->count() ;
            array_push($sPanelInfo , array('totalGuestToday' => $sTotalGuestToday)) ;

              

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


             
                $sPastMonthVisits = DB::table('restaurant_business_hours as rest')
                                    ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                                    ->where('rest.added_by' , session('customer_id'))->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sPastMontFirst) )
                                    ->where('rest.created_at' , '<=',date('Y-m-d 00:00:00', $sPastMontLast) )
                                    ->count() ;


                $sCurrMonthVisits = DB::table('restaurant_business_hours as rest')
                ->leftJoin('fuud_registered_users as user', 'user.reg_user_id', '=', 'rest.id')
                ->where('rest.added_by' , session('customer_id'))->where('rest.created_at' , '>=',date('Y-m-d 00:00:00', $sCurrMontFirst) )
                ->where('rest.created_at' , '<=',date('Y-m-d 00:00:00', $sCurrMontLast) )
                ->count() ;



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


                        $visitsData  = DB::table('restaurant_business_hours')
                                ->select(DB::raw('DAY(created_at) as day'), DB::raw('COUNT(*) as visit_count'))
                                ->where('added_by',session('customer_id')) 
                                ->whereMonth('created_at', $currentMonth)
                                ->whereYear('created_at', $currentYear)
                                ->groupBy(DB::raw('DAY(created_at)'))
                                ->pluck('visit_count', 'day')
                                
                                ->toArray();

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

                        // dd($visitsDataFilled) ;
                        
                    }catch(Exception $e){
                        echo $e->getMessage(); die ;
                          ErrorLogger::logError($e->getMessage());
                          return response()->json(['status' => false , 'currMonthDayWise' =>  []]) ;
                    }

        }
}   