<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\CategoryManagementModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryManagement extends Controller
{
    
    protected $sCatTable = 'category' ;

    public function OpenCategoryManagementPage(){

        return view('category_manage') ;
    }

    public function addCategoryByCustomer(Request $req){
            try{
            
                $sCategoryDesc = $req->cat_desciption  ? $req->cat_desciption : NULL ;
                // $sParentIdBySuper = $req->parentid ? $req->parentid : session('customer_id')  ;
                $sAddedBySuper = 1 ;


                $sCategoryAdd = DB::table("$this->sCatTable")
                                ->insert([
                                    'name' => $req->categoryName ,
                                    'description' => $sCategoryDesc  ,
                                    'parentid' => session('customer_id'),
                                    'added_by_super' => $sAddedBySuper ,
                                    'createdon' => now() ,
                                    'updatedon' => now()
                                ]) ;

                if($sCategoryAdd){
                    return response()->json(['status' => true]) ;
                }else{
                    return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                }
                
            }catch(Exception $e){
        
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
        }
    }

    public function fetchCategoryList(Request $req){
        try{

            $sCatid = $req->catid ;
            // $sParentId = $req->parentid  ?  $req->parentid  : session('customer_id') ;

            $sCat = '' ;

            $sCat = CategoryManagementModel::query();

            // $sCheckBySuperAdminType   = session('customer_type') ;

            // if($req->parentid){
            //     $sCheckBySuperAdminType =  2 ;
            // }

            //! will be comman categories 

            // if( $sCheckBySuperAdminType === 1) {
                $sCat->whereNotNull('id'); 
            // } else {
            //     $sCat->where('parentid', $sParentId );
            // }
            
            if(isset($sCatid) && $sCatid > 0){
                $sCat->where('id' , $sCatid );
            }
            
            $sResult = $sCat->select('id', 'name', 'parentid', 'description')
                            ->orderBy('id', 'desc')
                            ->get();
            

            if($sResult){
                return response()->json(['status' => true , 'data' => $sResult ]) ;
            }else{
                return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
            }
        }        
        catch(Exception $e){
         ErrorLogger::logError($e->getMessage());
         return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
        }
    }


    //! remove the category name
    public function removeCategoryName(Request $req){
        try{
            $sCatid = $req->Catgid ;

            $sCat = CategoryManagementModel::where('id' ,$sCatid)  ;
                
                if(session('customer_type') === 2){
                    $sCat->where('parentid', session('customer_id')) ;
                }

                    $sResult = $sCat->delete() ;

                    if($sResult){
                        return response()->json(['status' => true , 'data' => $sResult ]) ;
                    }else{
                        return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                    }
           
        }        
        catch(Exception $e){
         ErrorLogger::logError($e->getMessage());
         return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
        }
    }

    //! update category data
    public function modifyCategoryData(Request $req){
        try{
            $sCatId = $req->id ;
            $sCatName = $req->name ;
            $sCatDesc = $req->desc  ? $req->desc : NULL ;
            // $sParentId = $req->parentid  ?  $req->parentid : session('customer_id') ;

            $sCat  = DB::table($this->sCatTable)->where('id',$sCatId)
            ->update([
                        'name' => $sCatName ,
                        'description' => $sCatDesc ,
                        'createdon' => now() ,
                        'updatedon' => now() ,
                        
                    ]) ;
            

            if($sCat){
                return response()->json(['status' => true  ]) ;
            }else{
                return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
           }
    }


    public function checkDuplicateCategory(Request $req){
        try{
            $sCatname =  $req->catName ;
            $sCatData = '' ;

            $sCatId = $req->catid != null ? (int)$req->catid : 0;

            $sCategory = CategoryManagementModel::where('name', $sCatname);

            // if(session('customer_type') === 2 ){
            //     $sCategory->where('parentid', session('customer_id')) ;
            // }

            if ($sCatId > 0) {
                 $sCategory->where('id', '<>', $sCatId);
                            
               
            }

            $sResult = $sCategory->first();


            if(!is_null($sResult)){
                return response()->json(['status' => true ,'is_duplicate' => true ]) ;

            }else{
                return response()->json(['status' => true ,'is_duplicate' => false ]) ;
            }

        }catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
           }        
    
        }
    

}