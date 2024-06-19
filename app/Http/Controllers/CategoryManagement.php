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

                // $sCountry = $req->country ?  $req->country :  0 ;


                $sCategoryAdd = DB::table("$this->sCatTable")
                                ->insert([
                                    'name' => $req->categoryName ,
                                    'description' => $sCategoryDesc  ,
                                    'country'  => 0 ,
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
            $sCountryId = isset($req->country)  ?  $req->country  : 0  ;

            $sCat = '' ;

            $sCat = CategoryManagementModel::query();

            // $sCheckBySuperAdminType   = session('customer_type') ;

            // if($req->parentid){
            //     $sCheckBySuperAdminType =  2 ;
            // }

            // $sCat->leftJoin('countries as count' , 'count.id' ,'=' , 'category.country') ;

            // dd($sCountryId) ;

            // if($sCountryId > 0){
            //     $sCat->where('count.id'  , $sCountryId ) ;
            // }

            //! will be comman categories 

            // if( $sCheckBySuperAdminType === 1) {
                $sCat->whereNotNull('category.id'); 
            // } else {
            //     $sCat->where('parentid', $sParentId );
            // }
            
            if(isset($sCatid) && $sCatid > 0){
                $sCat->where('category.id' , $sCatid );
            }
            
            $sResult = $sCat->select('category.id','category.country' , 'category.name', 'category.parentid' , 'category.description')
                            ->orderBy('category.id', 'desc')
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
            // $sCountry = $req->countryId ;
            // $sParentId = $req->parentid  ?  $req->parentid : session('customer_id') ;

            $sCat  = DB::table($this->sCatTable)->where('id',$sCatId)
            ->update([
                        'name' => $sCatName ,
                        // 'country'  => $sCountry ,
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

            // $sCountry = $req->country ;

            $sCatId = $req->catid != null ? (int)$req->catid : 0;

            $sCategory = CategoryManagementModel::where('name', $sCatname);


            if ($sCatId > 0) {
                 $sCategory->where('id', '<>', $sCatId);

            }

            // if($sCountry){
            //     $sCategory->where('country', '=', $sCountry);
            // }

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