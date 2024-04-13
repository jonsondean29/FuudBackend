<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\BookingManagemnetModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingManagemnet extends Controller
{
    public function openCustomerBookingForm(){
        return view('add_booking') ;
    }

    public function addUserBookingForm(Request $req){

        $sType = $req->query('type') ;
        $sTypeParam = 0 ;
        if($sType === 'guest') {
            $sTypeParam = 1 ;
        }else{
            $sTypeParam = 2 ;
        }
        
        return view('user_booking' ,['type' =>  $sTypeParam]) ;
    }

    //! book table as a guest user
    public function bookTableUserGuests(Request $req){
       // dd($req) ;

        try{
            $sBook = new BookingManagemnetModel() ;
            $sBook->guest_name = $req->guest_name ;
            $sBook->guest_phone = $req->guest_phone ;
            $sBook->guest_email = $req->guest_email ;
            $sBook->no_of_guests = $req->no_of_guests ;
            $sBook->rest_id = $req->rest_id ;
            $sBook->time_slot = isset($req->time_slot) ? $req->time_slot : "N/A"   ;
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
            

        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'table' => $e->getMessage()]) ;
                 
     }
    }

    //! view the booking list

    public function viewBookingList(){

        return view('view_bookings_list') ;
    }

    //! fetch boking details
    public function fetchBookingListDetails(){
        try{
            $sSql = DB::table('fuud_booking_management as bok')
            ->leftJoin('restaurants as res' ,'res.id' ,'=' ,'bok.rest_id')
            ->where('bok.added_by',session('customer_id'))
            ->where('bok.deleted', '0')
            ->select('bok.*' ,'res.name as restName') 
            ->get() ;

            if($sSql){
                return response()->json(['status' => true , 'book' => $sSql ]) ;
            }else{
                return response()->json(['status' => true , 'book' => $sSql ]) ;
            }
            

        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
             ErrorLogger::logError($e->getMessage());
             return response()->json(['status' => false ,  'book' => $e->getMessage()]) ;
                 
     }
        
    }

    
}