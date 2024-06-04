<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\TagsManagerModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagsManagerController extends Controller
{
    // ['parentid' ,'tag_name','added_by_super'];

    public function openTagsManager(){
        try{

            return view('tags_manager') ;

        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
          }
    }


    //! check dupplicate tags
    
        public function checkDuplicateTags(Request $req){
            try{
                $sTagName =  $req->tagName ;
                $sTagData = '' ;

       

                $sOnAdd = $req->onAdd ; 
                $sParentId = $req->parentid  ? $req->parentid  : 0 ;



                if($sOnAdd){
                    foreach($sTagName as $key => $val){
                        $sTagModel = TagsManagerModel::where('tag_name', $val);

                        // if (session('customer_type') === 2) {
                        //     $sTagModel = $sTagModel->where('parentid', session('customer_id'));
                        // } else {
                        //     $sTagModel = $sTagModel->where('parentid', (int)$sParentId);
                        // }
                    
                        $sResult = $sTagModel->first();

                  
                        if (!is_null($sResult)) {
                            return response()->json(['status' => true, 'is_duplicate' => true]);
                        }
                    }

                    return response()->json(['status' => true, 'is_duplicate' => false]);
                    
                }


                // dd($req->all()) ;


                $sTagModel = TagsManagerModel::where('tag_name', $sTagName);


                // if(session('customer_type') === 2 ){
                //     $sTagModel->where('parentid', session('customer_id')) ;
                // }


                $sTagId = $req->tagid != null ? (int)$req->tagid : 0;
                if ($sTagId > 0) {
                    $sTagModel->where('id', '<>', $sTagId);
                                
                }

                $sResult = $sTagModel->first();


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


        //! add tags name

        public function addTagsManagerData(Request $req){
                try{
                
                    $sParentIdBySuper = $req->parentid ? $req->parentid : session('customer_id')  ;
                    $sAddedBySuper = $req->parentid ? 1 : 0 ;
                    $sTagName =  $req->tag_name  ;
                    $sResult = false ;
        
                
                    
                    foreach($sTagName as $key => $val){
                        $sTagAdd = new TagsManagerModel() ;
                        $sTagAdd->tag_name = $val ;
                        $sTagAdd->parentid = $sParentIdBySuper ;
                        $sTagAdd->added_by_super  = $sAddedBySuper ;
                        $sResult = $sTagAdd->save() ;
                    }

                
        
                    if($sResult){
                        return response()->json(['status' => true]) ;
                    }else{
                        return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                    }
                    
                }catch(Exception $e){
            
                    ErrorLogger::logError($e->getMessage());
                    return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
            }
        }



        //! fetch tag lkist here
        public function fetchTagsList(Request $req){
            try{
    
                $sTagid = $req->tagId ;
                $sParentId = $req->parentid  ?  $req->parentid  : session('customer_id') ;
    
                $sTag = '' ;
                $sResult = '' ;

                $sTag = TagsManagerModel::query();
    
                // $sCheckBySuperAdminType   = session('customer_type') ;
    
                // if($req->parentid){
                //     $sCheckBySuperAdminType =  2 ;
                // }
    
                // if( $sCheckBySuperAdminType === 1) {
                    $sTag->whereNotNull('fuud_tags.id')
                    ->leftJoin('fuud_customer_details as cust' ,'cust.cust_id','=','fuud_tags.parentid') ;
                              
                    if(isset($sTagid) && $sTagid > 0){
                        $sTag->where('fuud_tags.id' , $sTagid );
                    }
                    
                    $sResult = $sTag->select('fuud_tags.id', 'fuud_tags.tag_name', 'fuud_tags.parentid' , 'cust.cust_first_name' ,'cust.cust_last_name')
                                    ->orderBy('fuud_tags.id', 'desc')
                                    ->get();
                    
                    ;
                        //  ->leftJoin('restaurants as cust' , 'res.added_by' ,'=' , 'fuud_tags.parentid') ; 
                // } 
                
                // if( $sCheckBySuperAdminType === 2) { 
                    
                //     $sTag->where('parentid', $sParentId );

                //     if(isset($sTagid) && $sTagid > 0){
                //         $sTag->where('id' , $sTagid );
                //     }
                    
                //     $sResult = $sTag->select('id', 'tag_name', 'parentid')
                //                     ->orderBy('id', 'desc')
                //                     ->get();
                    
                // }
                
           
    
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


        

        //! modify tag data
        public function modifyTagData(Request $req){
            try{

                $sTagId = $req->id ;
                $sTagName = $req->name ;
                $sParentId = $req->parentid  ?  $req->parentid : session('customer_id') ;

                $sTag  = TagsManagerModel::where('id' , $sTagId)->first() ;
                $sTag->tag_name = $sTagName ;
                $sTag->parentid = $sParentId ;
                $sResult = $sTag->update() ;


                if($sResult){
                    return response()->json(['status' => true  ]) ;
                }else{
                    return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                }

            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
            }
        }

        //! remove the tags data
        public function removeTagName(Request $req){
            try{
                $sTagid = $req->TagId ;

                $sTag = TagsManagerModel::where('id' ,$sTagid)  ;
                        

                        if(session('customer_type') === 2){
                            $sTag->where('parentid', session('customer_id')) ;
                        }    

                        $sResult = $sTag->delete() ;


                        if($sResult){
                            return response()->json(['status' => true , 'data' => $sTag ]) ;
                        }else{
                            return response()->json(['status' => false ,'msg' => config('workflow.E1') ]) ;
                        }
            
            }        
            catch(Exception $e){
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false ,'msg' => config('workflow.E2') ]) ;
            }
        }
}
