<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\MenuModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function openMenuManager(){

        return view('menu_manager') ;
    }

    public function uploadRestaurantMenu(Request $req){
        try{

            // dd($req->all()) ;   

            $sLocation = 'app/menus' ;

            $sFileType = isset($req->file_type)  ? $req->file_type : 0 ; 
            $sRestId = isset($req->rest_id)  ? (int)$req->rest_id : 0 ; 
            $sFile = isset($req->file)  ? $req->file : 0 ; 

            if(strtolower($sFileType) === 'pdf'){

                $pdf = $req->file('file');
                $pdfName = time() . '.' . $pdf->getClientOriginalExtension();
// dd($pdfName) ;
                $sMenu = MenuModel::create([
                    'restroid' =>  $sRestId ,
                    'file_type'  => 'pdf' ,
                    'pdffile' =>   $pdfName ,
                    'imgfile'  => NULL ,
                    'createdon' => now() ,

                ]) ;

                if($sMenu){
                    $menuPath =  $pdf->move(storage_path($sLocation) , $pdfName) ;
                
                    return  response()->json(['status'=> true  ]) ;
                }else{
                    return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;

                }

       

            }else if(strtolower($sFileType) == 'img'){

                $img = $req->file('file');
                $imgName = time() . '.' . $img->getClientOriginalExtension();

                $sImage = MenuModel::create([
                    'restroid' =>  $sRestId ,
                    'file_type'  => 'img' ,
                    'pdffile' =>   NULL  ,
                    'imgfile'  => $imgName  ,
                    'createdon' => now() ,

                ]) ;

                if($sImage){
                    $imgPath =  $img->move(storage_path($sLocation) , $imgName) ;

                    return  response()->json(['status'=> true  ]) ;
                }else{
                    return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;

                }



            }else{
                return redirect()->back() ;
            }
            
        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;
        } 
    }

    //! view the menu
    public function viewRestaurantMenu(Request $req){
        try{

            return view('view_menu_list') ;

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;
        } 


    }

    
    //! fetch the menu
    public function fetchRestaurantMenu(Request $req){

        try{
            $sRestId = isset($req->restId)  ? (int)$req->restId : 0 ;

            // dd($sRestId) ;

            $sMennu = DB::table('restaurantmenu as menu')->leftJoin('restaurants as rest'  , 'rest.id' , '=' ,'menu.restroid') ;

                if($sRestId > 0){
                    $sMennu->where('menu.restroid' , $sRestId) ;
                }

            $sResult =  $sMennu->select('menu.*' ,  'rest.name as restName')->get() ;


            if($sResult){
                return  response()->json(['status'=> false , 'data' =>  $sResult ]) ;
            }else{
                return  response()->json(['status'=> false , 'msg' => config('workflow.E1')]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;
        } 


    }

    //! remove

    public function menuRestaurantMenu(Request $req){
        try{

            $sMenu =  MenuModel::find($req->id)->delete() ;
            
            if($sMenu){
                return response()->json(['status' => true ,'is_deleted' => true]) ;
            }else{
                return  response()->json(['status'=> false , 'msg' => config('workflow.E1')]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;
        } 


    }


    //! downlaod the menu
    public function downloadRestMenuFile(Request $req){
        try{

            $sfileName = isset($req->filename) ? $req->filename : '' ;

            $filePath = 'menus/' . $sfileName;

            if (Storage::disk('local')->exists($filePath)) {
                // Get the content type of the file
                $contentType = Storage::disk('local')->mimeType($filePath);

                // Return the file as a download
                return Storage::disk('local')->download($filePath, $sfileName, [
                    'Content-Type' => $contentType,
                ]);
            } else {
                // Handle the case when the file does not exist
                return response()->json(['msg' => config('workflow.E7')], 404);
            }

            

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;
        } 
    }

}
