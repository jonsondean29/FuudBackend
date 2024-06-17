<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ExcelSheetController extends Controller
{

    public function exportBookingListData(Request $req){

        $spreadsheet = new Spreadsheet();
        
        // Assuming $spreadsheet is your PhpSpreadsheet object
        $sheet = $spreadsheet->getActiveSheet();
        // Define dynamic header names
        $headerNames = ['Sr No', 'Full Name','Phone No','Email', 'Created At'];

        foreach ($headerNames as $header) { 
        $sheet->insertNewRowBefore(1);
        }
        // Set dynamic header row values
        foreach (range('A', 'Z') as $index => $column) {
            $cell = $column . '4';
            $sheet->setCellValue($cell, $headerNames[$index] ?? '')
                  ->getStyle($cell)
                  ->getFont()
                  ->setBold(true);
        }
        
        // Add some data to the sheet
        $sheet->setCellValue('A1', 'Booking List')->getStyle('A1')->getFont()->setBold(true);
        $sheet->setCellValue('A2', "Today'Date")->getStyle('A2')->getFont()->setBold(true);
        $sheet->setCellValue('B2', date('d-m-Y H:i:s'))->getStyle('B2')->getFont()->setBold(true);

        // Find the last column with data
        $lastColumn = $sheet->getHighestDataColumn();
        $headerRange = 'A1:' . $lastColumn . (count($headerNames) + 1);
        // $sheet->getStyle($headerRange)->applyFromArray($styleArray);
        
        // Automatically adjust the column width
        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Insert a new row for data
        $sheet->insertNewRowBefore((count($headerNames) + 2));

            $sData = [] ;
         //! get all user data
        // Using dependency injection to access ControllerA
        $sBookings = app(BookingManagemnet::class);



        //! date filters
        $sFromDate = $req->fromDate ;
        $sToDate = $req->toDate ;


        $data = [
            'response' => true,
            'fromdate' => $sFromDate,
            'todate' =>   $sToDate
        ];
        
        $request = Request::create('', 'GET', $data);
        $sData = $sBookings->fetchBookingListDetails($request);

        $sBook = $sData;


        // dd($sBook) ;

        $row = 5 ; 
        //! insert data into the sheet
       // $i = 1 ;
        foreach($sBook  as $index => $data){
            // dd($data-> reg_user_fname) ;
            $sheet->setCellValue('A' .  $index + $row , $index + 1);
            $sheet->setCellValue('B' .  $index +  $row , $data->reg_user_fname ." ".$data->reg_user_lname );
            $sheet->setCellValue('C' .  $index +  $row , $data->reg_user_phone);
            $sheet->setCellValue('D' .  $index +  $row , $data->reg_user_email);
            $sheet->setCellValue('E' .  $index +  $row , date('d-m-Y H:i:s' , strtotime($data->created_at)));

            
        }
        // 'Sr No', 'Full Name','Phone No','Email', 'Restaurant' ,'Day' ,'Booked Slot'];
        $sFileName = "Fuud_Booking_list_" . time() ;
        $sFullFileName  = $sFileName .'.xlsx'; 
        
        $fullFilePath = Storage::disk('excelpath')->path($sFullFileName);
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($fullFilePath);
        
        // Return a response with a download link
        return response()->download($fullFilePath, $sFullFileName);
    }


    //! fetch all the booking Excel data
    public function exportAllBookingList(Request $req){

        $spreadsheet = new Spreadsheet();
        

        $sheet = $spreadsheet->getActiveSheet();

        $headerNames = ['Sr No', 'Full Name','Phone No','Email', 'Booked Day' ,'Booked Time', 'Booked Date' ];
        // Insert new rows at the top based on the number of dynamic headers
        foreach ($headerNames as $header) { 
        $sheet->insertNewRowBefore(1);
        }
        // Set dynamic header row values
        foreach (range('A', 'Z') as $index => $column) {
            $cell = $column . '4';
            $sheet->setCellValue($cell, $headerNames[$index] ?? '')
                  ->getStyle($cell)
                  ->getFont()
                  ->setBold(true);
        }
        
        // Add some data to the sheet
        $sheet->setCellValue('A1', 'Restaurant All Booking List')->getStyle('A1')->getFont()->setBold(true);
        $sheet->setCellValue('A2', "Today'Date")->getStyle('A2')->getFont()->setBold(true);
        $sheet->setCellValue('B2', date('d-m-Y H:i:s'))->getStyle('B2')->getFont()->setBold(true);

        // Find the last column with data
        $lastColumn = $sheet->getHighestDataColumn();
        $headerRange = 'A1:' . $lastColumn . (count($headerNames) + 1);
        // $sheet->getStyle($headerRange)->applyFromArray($styleArray);
        
        // Automatically adjust the column width
        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Insert a new row for data
        $sheet->insertNewRowBefore((count($headerNames) + 2));

            $sData = [] ;
         //! get all user data
        // Using dependency injection to access ControllerA
        $sBookings = app(BookingManagemnet::class);



        //! date filters
        $sFromDate = $req->fromDate ;
        $sToDate = $req->toDate ;
        $sRestId  = $req->restId ;


        $data = [
            'response' => true,
            'fromdate' => $sFromDate,
            'todate' =>   $sToDate ,
            'restAllBook' => true ,
            'restId' => $sRestId ,

        ];
        
        $request = Request::create('', 'GET', $data);
        $sData = $sBookings->fetchBookingListDetails($request);

        $sBook = $sData;


        // dd($sBook) ;

        $row = 5 ; 
        //! insert data into the sheet
       // $i = 1 ;
        foreach($sBook  as $index => $data){
            // dd($data-> reg_user_fname) ;
            $sheet->setCellValue('A' .  $index + $row , $index + 1);
            $sheet->setCellValue('B' .  $index +  $row , $data->reg_user_fname ." ".$data->reg_user_lname );
            $sheet->setCellValue('C' .  $index +  $row , $data->reg_user_phone);
            $sheet->setCellValue('D' .  $index +  $row , $data->reg_user_email);
            $sheet->setCellValue('E' .  $index +  $row , $data->bussiness_hour_day);
            $sheet->setCellValue('F' .  $index +  $row , date('H:i' , strtotime($data->bussiness_hour_time)));
            $sheet->setCellValue('G' .  $index +  $row , date('d-m-Y' , strtotime($data->booked_date)));


            
        }
        // 'Sr No', 'Full Name','Phone No','Email', 'Restaurant' ,'Day' ,'Booked Slot'];
        $sFileName = "Fuud_Booking_list_" . time() ;
        $sFullFileName  = $sFileName .'.xlsx'; 
        
        // Save the spreadsheet to a file
        $fullFilePath = Storage::disk('excelpath')->path($sFullFileName);
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($fullFilePath);
        
        // Return a response with a download link
        return response()->download($fullFilePath, $sFullFileName);
    }


    public function exportEndUserDetails(Request $req){

        $spreadsheet = new Spreadsheet();
        

        $sheet = $spreadsheet->getActiveSheet();

        $headerNames = ['Sr No', 'Full Name','Phone No','Email',  'Booked Day' , 'Booked Time' , 'Booked On' ];
        // Insert new rows at the top based on the number of dynamic headers
        foreach ($headerNames as $header) { 
        $sheet->insertNewRowBefore(1);
        }
        // Set dynamic header row values
        foreach (range('A', 'Z') as $index => $column) {
            $cell = $column . '4';
            $sheet->setCellValue($cell, $headerNames[$index] ?? '')
                  ->getStyle($cell)
                  ->getFont()
                  ->setBold(true);
        }
        
        // Add some data to the sheet
        $sheet->setCellValue('A1', 'Restaurant All Booking List')->getStyle('A1')->getFont()->setBold(true);
        $sheet->setCellValue('A2', "Today'Date")->getStyle('A2')->getFont()->setBold(true);
        $sheet->setCellValue('B2', date('d-m-Y H:i:s'))->getStyle('B2')->getFont()->setBold(true);

        // Find the last column with data
        $lastColumn = $sheet->getHighestDataColumn();
        $headerRange = 'A1:' . $lastColumn . (count($headerNames) + 1);
        // $sheet->getStyle($headerRange)->applyFromArray($styleArray);
        
        // Automatically adjust the column width
        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Insert a new row for data
        $sheet->insertNewRowBefore((count($headerNames) + 2));

            $sData = [] ;
         //! get all user data
        // Using dependency injection to access ControllerA
        $sBookings = app(BookingManagemnet::class);



        //! date filters
        $sFromDate = $req->fromDate ;
        $sToDate = $req->toDate ;
        $sIsReg  = $req->isreg ;

        $sRestid = isset($req->restId ) ? $req->restId  : NULL ;


        $data = [
            'response' => true,
            'fromdate' => $sFromDate,
            'todate' =>   $sToDate ,
            'isreg' => $sIsReg ,
            'restId'  => $sRestid ,

        ];

        // dd($data) ;
        
        $request = Request::create('', 'GET', $data);
        $sData = $sBookings->fetchEndUserBookingList($request);

        $sBook = $sData;


        // dd($sBook) ;

        $row = 5 ; 
        //! insert data into the sheet
       // $i = 1 ;
        foreach($sBook  as $index => $data){
            // dd($data-> reg_user_fname) ;
            $sheet->setCellValue('A' .  $index + $row , $index + 1);
            $sheet->setCellValue('B' .  $index +  $row , $data->reg_user_fname ." ".$data->reg_user_lname );
            $sheet->setCellValue('C' .  $index +  $row , $data->reg_user_phone);
            $sheet->setCellValue('D' .  $index +  $row , $data->reg_user_email);
            $sheet->setCellValue('E' .  $index +  $row , $data->bussiness_hour_day);
            $sheet->setCellValue('F' .  $index +  $row , date('H:i' , strtotime($data->bussiness_hour_time)));
            $sheet->setCellValue('G' .  $index +  $row , date('d-m-Y' , strtotime($data->booked_date)));


            
        }
        // 'Sr No', 'Full Name','Phone No','Email', 'Restaurant' ,'Day' ,'Booked Slot'];
        $sFileName = "Fuud_Booking_list_" . time() ;
        $sFullFileName  = $sFileName .'.xlsx'; 
        
        // Save the spreadsheet to a file
        $fullFilePath = Storage::disk('excelpath')->path($sFullFileName);
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($fullFilePath);
        
        // Return a response with a download link
        return response()->download($fullFilePath, $sFullFileName);
    }
    
}