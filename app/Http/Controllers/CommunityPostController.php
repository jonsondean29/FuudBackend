<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\CommunityPostModel;
use App\Models\CommunityReplyModel;
use Exception;
use Illuminate\Http\Request;

class CommunityPostController extends Controller
{
    public function viewCommunityPostsUsers(){

        try{

            if(session('customer_type') === 1){

                return view('community.community_post') ;

            }else{

                return redirect()->route('customer.admin_panel') ;
            }

        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return false  ;
    
        }
    }


    //! fetch the community all post and replies
    public function fetchAllCommunityPosts(){
        try{

            $sCommPost = CommunityPostModel::leftJoin('user as user' , 'user.id' ,'=' , 'community.creatorid')
                        ->select('user.name' , 'user.id as userId' , 'community.*')
                        ->get() ;

            if($sCommPost){
                return response()->json(['status' => true , 'data' => $sCommPost]) ;
            }else{
                return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
            }

        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
    
        }

    }


    //! show the single community post

    public function showSingleCoomunityPost(Request $req){

        try{

            $sPostModel = CommunityPostModel::leftJoin('user as user' , 'user.id' ,'=' , 'community.creatorid')
                                // ->leftJoin('communityreply as rep' ,'rep.communityid' , '=' , 'community.id')
                                // ->select('user.name' , 'user.id as userId' , 'community.*' , 'rep.description as replyDesc', 'rep.userType as userType' ,'rep.is_admin_reply')
                                ->select('user.name' , 'user.id as userId' ,'user.name as postUserName' , 'community.*' )
                                ->get() ;

                    $replyArrray = [] ;
                    $finalPostModel = [];

                    foreach($sPostModel as $key => $val){
                        $sComId = (int)$val['id'] ;
                        $sGetReplies = CommunityReplyModel::where('communityid' , $sComId)->get() ;

                            $sPostWithReplies = [
                                'post' => $val,
                                'replies' => $sGetReplies
                            ];
                            
                            array_push($finalPostModel, $sPostWithReplies); 

                    }



            return view('community.single_community_post' , ['finalPostModel' => $finalPostModel ]) ;
        }catch(Exception $e){
            // session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;
    
        }
    }


    //! register replies here

    public function saveComunityPostReply(Request $req){
        try{

            if(session('customer_type') === 1 ){
                // dd($req->all()) ;

                $sReply = CommunityReplyModel::insert([
                    'communityid' => $req->communityid ,
                    'description' => $req->reply ,
                    'usertype'  => 'Super admin' ,
                    'parentid'  => session('customer_id') ,
                    'userid'  => 0 ,
                    'is_admin_reply' => 1 ,
                    'lastreply' => now() ,
                    'createdon' => now() ,
                ]);

                if( $sReply ){
                    session(['msg' => 'Reply Sent to the Post .' ]) ;
                    return redirect()->back() ;
                }else{
                    session(['msg' => config('workflow.E1') ]) ;
                    return redirect()->back() ;
                }
            

            }else{
                return redirect()->route('customer.admin_panel') ;
            }


        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]) ;
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
    
        }
    }

    //! remove the community
    public function removeComunityPost(Request $req){
        try{

            $sId = isset($req->comId) ? (int)$req->comId : 0 ;


            if($sId > 0){
                    $sCom = CommunityPostModel::where('id' , $sId)->delete() ;

                    if($sCom){
                        return response()->json(['status' => true ]) ;
                    }else{
                        return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
                    }
            }


            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;

            }

    }

    public function removeComunityPostReply(Request $req){
        try{

            $sId = isset($req->replyId) ? (int)$req->replyId : 0 ;


            if($sId > 0){
                    $sCom = CommunityReplyModel::where('id' , $sId)->delete() ;

                    if($sCom){
                        return response()->json(['status' => true]) ;
                    }else{
                        return response()->json(['status' => false , 'msg' => config('workflow.E1')]) ;
                    }
            }


            }catch(Exception $e){
                ErrorLogger::logError($e->getMessage());
                return response()->json(['status' => false , 'msg' => config('workflow.E2')]) ;

            }

    }


}
