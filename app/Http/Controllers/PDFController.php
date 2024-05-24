<?php

namespace App\Http\Controllers;

use App\Models\RegistrationUserModel;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTime;
use Illuminate\Http\Request;

class PDFController extends Controller
{
    public function printUserInvoice(Request $req){

        $sBookignID = $req->query('bookId') ;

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
            'booking_date' => $sCompleteDate ,
            // 'invoice_no' => '#VL25000365',
            'guests' => $sGetUser['no_of_guests'] ,
            // 'invoice_total' => '$7860.00',
        ];


        // dd($data) ;


        $pdf = Pdf::loadView('enduserBooking.end_user_invoice'   ,   $data   );
        return $pdf->download('invoice.pdf'); 
    }
}
