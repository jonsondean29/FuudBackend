<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorLogger;
use App\Models\AuthenticationCustModel;
use App\Models\CategoryManagementModel;
use App\Models\CouponsModel;
use App\Models\MenuModel;
use App\Models\RestaurantManagementModel;
use App\Models\RestaurantUserModel;
use App\Models\ShiftScheduleModel;
use App\Models\ShiftTimingModel;
use App\Models\TableManagementModel;
use App\Models\TagsManagerModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class RestaurantManagement extends Controller
{

    protected $RestImage =  'restaurantimages' ;
    protected $sRestTab =  'restaurants' ;
    
    public function addCustomerRestaurant(){
        return view('add_restaurant') ;
    }


    //! register the restaurant data
    public function registerRestaurantData(Request $req){


    try{
        // dd($req->all());
  
        $sGetParentId = session('customer_id') ;
        $sSuperAdded = 0 ;
        if(session('customer_type') ===  1 && $req->parentid ){
            $sGetParentId = $req->parentid ;
            $sSuperAdded = 1 ;
        }   

      
        //! get category name by id  
        $sCategoryIds = implode(',',$req->categoryname) ;
        $sCategoryName = DB::table('category')->whereIn('id',$req->categoryname)->select('name')->pluck('name')->toArray();

        //! store tag id here and get tags name from tag id
        $sTagsId = implode(',',$req->tags) ;
        $sTags = DB::table('fuud_tags')->whereIn('id', $req->tags)->select('tag_name')->pluck('tag_name')->toArray();



        //! add the tags here
        $sAddNewTags = $req->use_AddNew_Tag_btn  ;
        $sAddNewTagInput = $req->use_add_new_tags  ;
        $sNewTagsId =  0 ;

        $tagsArray =  [] ;

        if(isset($req->use_add_new_tags)){
            $tagsArray =  explode(',', $sAddNewTagInput) ;

            // Trim whitespace from each element in the array
            $tagsArray = array_map('trim', $tagsArray);

        }


      

        
        //! insert the restaurant data 
        $sRest = new RestaurantManagementModel() ;
        $sRest->name = $req->name ;
        $sRest->added_by = $sGetParentId ;
        $sRest->phone = $req->phone ;
        $sRest->alternate_phone = isset($req->alternate_phone) ? $req->alternate_phone : "N/A" ;

        $sRest->categoryid = $sCategoryIds ;
        $sRest->added_by_super = $sSuperAdded ;

        //! tags functioanlity here

        $sAllTagdId = trim($sTagsId) ;

        // dd($tagsArray  , $sAllTagdId  ) ;
        if(isset($sAddNewTags) &&  isset($sAddNewTagInput) ){

            foreach($tagsArray as $key => $val){
                
                $sTagAdd = new TagsManagerModel() ;
                $sTagAdd->tag_name = $val ;
                $sTagAdd->parentid = session('customer_id') ;
                $sTagAdd->added_by_super  = 0 ;
                $sResult = $sTagAdd->save() ;
                $sNewTagsId = $sTagAdd->id ;

                $sAllTagdId = trim($sAllTagdId) . ',' . $sNewTagsId ;

                array_push($sTags, $val);
                

            }

        }

        $sRest->tags = implode(',', $sTags); 
        $sRest->tagsId = $sAllTagdId ;

        $sRest->shortdescription = $req->shortdescription ;
        $sRest->description = $req->description ;
        $sRest->location = $req->location ;
        $sRest->city = $req->restcity ;
        $sRest->state = $req->state ;

        $sRest->pincode = $req->pincode ;
        $sRest->lat = $req->lat ;
        $sRest->lng = $req->lng ;

        //! fetch country shortname
   
        $sCuntShort = DB::table('countries')->whereRaw('LOWER(country_name) = ?', [strtolower($req->docuntry)])->select('short_name')->first();
        $sRest->docuntry = $sCuntShort->short_name ;

        //! addresses
        $sRest->address_1 = $req->address_1 ;
        $sRest->address_2 = isset($req->address_2) ? $req->address_2   :"N/A" ;
        
        $sRest->categoryname = implode(',', $sCategoryName) ;

        //! check empty 
        $sRest->fblink = $req->fblink  ? $req->fblink : "N/A" ;
        $sRest->instalink = $req->instalink ? $req->instalink : "N/A" ;
        $sRest->barcode = $req->barcode  ? $req->barcode :"N/A" ;
        $sRest->rating = $req->rating ? $req->rating : 0.00 ;
        $sRest->totreviews = $req->totreviews ?  $req->totreviews : 0 ;
        $sRest->subregion = $req->subregion ?  $req->subregion : "N/A" ;

        $sRest->slug = $req->slug ? $req->slug : "N/A" ;
        $sRest->isactive =  $req->isactive   ? $req->isactive  :  1;
        $sRest->isexclusive = isset($req->isexclusive) ? $req->isexclusive : 0 ;
        $sRest->isperks = 1 ;

        $sRest->createdon = date('Y-m-d H:i:s');
        $sRest->updatedon = date('Y-m-d H:i:s');

        //! addd the third party if present
        if(isset($req->use_third_party_check) &&  isset($req->use_third_party_booking) && $req->use_third_party_booking !== "" ){
             $sRest->use_third_party_check = 1 ;
             $sRest->use_third_party_book_url = isset($req->use_third_party_booking) ? $req->use_third_party_booking : NULL ;

             $sRest->booking_url = $req->use_third_party_booking ;
        }else{
            $sRest->booking_url = config('workflow.booking_url') . "reservations/{$req->slug}" ;

        }

        // booking_url


        if ($req->file('mainimg')) {
            $imageName = time()."_".$req->file('mainimg')->getClientOriginalName() ;
			
			
							    //! store the image to other locations
								$disk = 'restaurant';
								$directory = '';
								$uploadedFile = $req->file('mainimg');


            
           // $sUploaded = $req->mainimg->move(public_path('restaurantImages'), $imageName);
			
								$sUploaded = 	Storage::disk($disk)->putFileAs($directory, $uploadedFile, $imageName);	
							
							
							$sConstructImgPath = 'resources/restaurant/' . $imageName ;
			


           
            
            if($sUploaded){
                $sRest->mainimg = $sConstructImgPath;
            }
        }

        //! add the google rating and price here
        $sRest->rating  = $req->rating2 ?  $req->rating2 : 0.0  ;
        $sRest->rating_link  = $req->rating_link ?  $req->rating_link : 'N/A'  ;

        $sRest->price  = $req->price ?  $req->price : 0  ;
        
        //! save the form data
        $sResult = $sRest->save() ;

    
        //! add the multiple images here
        if($sRest->id){
	if ($req->hasFile('imagefile')) {
						// dd($req->file('imagefile'));
						foreach ($req->file('imagefile') as $image) {
							
							// Generate a unique filename for each image
							$imagefileName = time() . "_" . $image->getClientOriginalName();

    							    //! store the image to other locations
								$disk = 'restaurant';
								$directory = '';
								$uploadedFile = $image;

								// $imageName = $uploadedFile->getClientOriginalName();
								$sUploaded = Storage::disk($disk)->putFileAs($directory, $uploadedFile, $imagefileName);

							$sConstructImgPath = 'resources/restaurant/' . $imagefileName ;
                

							// Check if the file was uploaded successfully
							if ($sUploaded) {
								// Insert the image details into the database
								DB::table($this->RestImage)->insert([
									'restroid' => $sRest->id,
									'imgfile' => $sConstructImgPath,
									'createdon' => now(),
								]);
							}
						}
					}



        }


        if($sResult){
            session(['msg' => config('workflow.S1')]);
            return redirect()->back()->with('success','Restaurant Added SuccessFully') ;
        }else{
            session(['msg' => config('workflow.E1')]);
            return redirect()->back()->with('error','Error !! Please Try After Some Time') ;
        }
        
        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]);
          
            ErrorLogger::logError($e->getMessage());
            return redirect()->back()->with('error','Some Error Occured ') ;
     }
    }

    public function viewRestaurantList(){
        return view('view_restaurant_list') ;
    }

    //! fetch all the restaurant data list 47
    public function fetchRestaurantList(Request $req){

        try{
            
            //! owner and category id by filter 
            $sOwnerId = isset($req->ownerId)  ?  (int)$req->ownerId :  0;
            $sCatId = isset($req->catId)  ?   (int)$req->catId :  0;

            $sCountryId =  isset($req->coutryId) ?  $req->coutryId :  0 ;

            //! from the filter view restaurant 
            $sCountryName =  isset($req->countryName) ?  $req->countryName :  0 ;

            

            $sRest = RestaurantManagementModel::query();


            $sRest
            ->leftJoin('fuud_tags as tag', function ($join) {
                $join->whereRaw("FIND_IN_SET(tag.id, restaurants.tags)");
            }) ;

            //! owner filter here
            if($sOwnerId && $sOwnerId > 0){
                $sRest->where('restaurants.added_by' , $sOwnerId ) ;
            } 
            // dd($sOwnerId);
            //! category  filter here
            if ($sCatId && $sCatId > 0) {
                $sRest->whereRaw("FIND_IN_SET(?, restaurants.categoryid)", [$sCatId]);
            }


            if($sCountryId ){

                    $sCountry =  DB::table('countries')->whereRaw("LOWER(country_name) =  ?" , [strtolower($sCountryId)])->select('short_name')->first() ;

                    $cName = $sCountry->short_name ;
                    // $sGetAllRest  = RestaurantManagementModel::whereRaw('LOWER(docuntry) = ?', [strtolower($cName)])->get() ;

                    // dd($sGetAllRest);
                    $sRest->whereRaw('LOWER(docuntry) = ?', [strtolower($cName)] ) ;
            }

            if($sCountryName){
                $sRest->whereRaw('LOWER(docuntry) = ?', [strtolower($sCountryName)] ) ;

            }
    


            $sRest->select(
                'restaurants.id',
                'restaurants.name',
                'restaurants.added_by',
                'restaurants.categoryid',
                'restaurants.categoryname',
                'restaurants.tags',
                'restaurants.shortdescription',
                'restaurants.description',
                'restaurants.location',
                'restaurants.address_1',
                'restaurants.address_2',
                'restaurants.city',
                'restaurants.state',
                'restaurants.docuntry',
                'restaurants.totfav',
                'restaurants.totbeen',
                'restaurants.tottry',
                'restaurants.pincode',
                'restaurants.phone',
                'restaurants.lat',
                'restaurants.lng',
                'restaurants.fblink',
                'restaurants.instalink',
                'restaurants.rating',
                'restaurants.totreviews',
                'restaurants.barcode',
                'restaurants.slug',
                'restaurants.createdon',
                'restaurants.updatedon',
                'restaurants.isactive',
                'restaurants.isexclusive',
                'restaurants.isperks',
                'restaurants.mainimg',
                'restaurants.subregion',
                'restaurants.use_third_party_check',
                'restaurants.use_third_party_book_url',
                'restaurants.updated_ip',
                'restaurants.updated_by',
                'restaurants.updated_by_name',
                'restaurants.added_by_super',
                'restaurants.deleted',
                'restaurants.created_at',
                'restaurants.updated_at',
                DB::raw('GROUP_CONCAT(tag.tag_name) as tagNames')
            )
            ->groupBy('restaurants.id',
                    'restaurants.name',
                    'restaurants.added_by',
                    'restaurants.categoryid',
                    'restaurants.categoryname',
                    'restaurants.tags',
                    'restaurants.shortdescription',
                    'restaurants.description',
                    'restaurants.location',
                    'restaurants.address_1',
                    'restaurants.address_2',
                    'restaurants.city',
                    'restaurants.state',
                    'restaurants.docuntry',
                    'restaurants.totfav',
                    'restaurants.totbeen',
                    'restaurants.tottry',
                    'restaurants.pincode',
                    'restaurants.phone',
                    'restaurants.lat',
                    'restaurants.lng',
                    'restaurants.fblink',
                    'restaurants.instalink',
                    'restaurants.rating',
                    'restaurants.totreviews',
                    'restaurants.barcode',
                    'restaurants.slug',
                    'restaurants.createdon',
                    'restaurants.updatedon',
                    'restaurants.isactive',
                    'restaurants.isexclusive',
                    'restaurants.isperks',
                    'restaurants.mainimg',
                    'restaurants.subregion',
                    'restaurants.use_third_party_check',
                    'restaurants.use_third_party_book_url',
                    'restaurants.updated_ip',
                    'restaurants.updated_by',
                    'restaurants.updated_by_name',
                    'restaurants.added_by_super',
                    'restaurants.deleted',
                    'restaurants.created_at',
                    'restaurants.updated_at'
            );
        


            if(session('customer_type') === 1){
                $sRest->whereNotNull('restaurants.id'); 
            }else{
                $sRest->where('restaurants.added_by', session('customer_id')) ;
            }

            $sRest->orderBy('restaurants.id', 'desc') ;

            $sResult = $sRest->get();

            //! fetch the country name with the shortname
            foreach ($sResult as $key => $value) {
                $sCuntShort = DB::table('countries')->whereRaw('LOWER(short_name) = ?', [strtolower($value['docuntry'])])->select('country_name')->first();
                if($sCuntShort){
                    $value['docuntry'] = $sCuntShort->country_name ;
                }
            }


            
       
            if(session('parent_id') !== null){
                // dd("asdasds");  
              
               $sUsersMappedRest =  DB::table('fuud_restaurant_users as users')
                        ->select( 'restaurants.*')
                   
                        ->leftJoin('restaurants', function($join) {
                            $join->on(DB::raw("FIND_IN_SET(restaurants.id, users.user_rest_mapping)"), '>', DB::raw("0"));
                        })
                        ->leftJoin('fuud_tags as tag', function ($join) {
                            $join->whereRaw("FIND_IN_SET(tag.id, restaurants.tags)");
                        })
                        ->select(
                            'restaurants.id',
                            'restaurants.name',
                            'restaurants.added_by',
                            'restaurants.categoryid',
                            'restaurants.categoryname',
                            'restaurants.tags',
                            'restaurants.shortdescription',
                            'restaurants.description',
                            'restaurants.location',
                            'restaurants.address_1',
                            'restaurants.address_2',
                            'restaurants.city',
                            'restaurants.state',
                            'restaurants.docuntry',
                            'restaurants.totfav',
                            'restaurants.totbeen',
                            'restaurants.tottry',
                            'restaurants.pincode',
                            'restaurants.phone',
                            'restaurants.lat',
                            'restaurants.lng',
                            'restaurants.fblink',
                            'restaurants.instalink',
                            'restaurants.rating',
                            'restaurants.totreviews',
                            'restaurants.barcode',
                            'restaurants.slug',
                            'restaurants.createdon',
                            'restaurants.updatedon',
                            'restaurants.isactive',
                            'restaurants.isexclusive',
                            'restaurants.isperks',
                            'restaurants.mainimg',
                            'restaurants.subregion',
                            'restaurants.use_third_party_check',
                            'restaurants.use_third_party_book_url',
                            'restaurants.updated_ip',
                            'restaurants.updated_by',
                            'restaurants.updated_by_name',
                            'restaurants.added_by_super',
                            'restaurants.deleted',
                            'restaurants.created_at',
                            'restaurants.updated_at',
                            'restaurants.booking_url' ,
                            DB::raw('GROUP_CONCAT(tag.tag_name) as tagNames')
                        )
                        ->groupBy('restaurants.id',
                        'restaurants.booking_url' ,
                                'restaurants.name',
                                'restaurants.added_by',
                                'restaurants.categoryid',
                                'restaurants.categoryname',
                                'restaurants.tags',
                                'restaurants.shortdescription',
                                'restaurants.description',
                                'restaurants.location',
                                'restaurants.address_1',
                                'restaurants.address_2',
                                'restaurants.city',
                                'restaurants.state',
                                'restaurants.docuntry',
                                'restaurants.totfav',
                                'restaurants.totbeen',
                                'restaurants.tottry',
                                'restaurants.pincode',
                                'restaurants.phone',
                                'restaurants.lat',
                                'restaurants.lng',
                                'restaurants.fblink',
                                'restaurants.instalink',
                                'restaurants.rating',
                                'restaurants.totreviews',
                                'restaurants.barcode',
                                'restaurants.slug',
                                'restaurants.createdon',
                                'restaurants.updatedon',
                                'restaurants.isactive',
                                'restaurants.isexclusive',
                                'restaurants.isperks',
                                'restaurants.mainimg',
                                'restaurants.subregion',
                                'restaurants.use_third_party_check',
                                'restaurants.use_third_party_book_url',
                                'restaurants.updated_ip',
                                'restaurants.updated_by',
                                'restaurants.updated_by_name',
                                'restaurants.added_by_super',
                                'restaurants.deleted',
                                'restaurants.created_at',
                                'restaurants.updated_at'
                        )
                        ->where('users.id' ,session('customer_id'))->get();

                    //! fetch the country name with the shortname
                    foreach ($sUsersMappedRest as $key => $value) {
                        $sCuntShort = DB::table('countries')->whereRaw('LOWER(short_name) = ?', [strtolower($value['docuntry'])])->select('country_name')->first();
                        if($sCuntShort){
                            $value['docuntry'] = $sCuntShort->country_name ;
                        }
                    }


                return  $sUsersMappedRest ;
            }       
           
            // dd($sResult);

            return  $sResult ;
        }catch(Exception $e){
            session(['msg' => 'Some Error Occured!!']);
            // echo  $e->getMessage();die;
            ErrorLogger::logError($e->getMessage());
            return false  ;
    
        }
    }


    //! remove the  data 
    public function removeRestaurantData(Request $req){
        
        $sResId = $req->input('rest_id') ;

        try{
            $sRest =  RestaurantManagementModel::where('id', $sResId)->delete();
        
            // $sRest->deleted = '0' ;
            // $sdeleted = $sRest->update() ;

            if($sRest){
                return response()->json(['is_deleted' => true]) ;
            }else{
                session(['msg' => config('workflow.E1')]) ;
                return redirect()->back() ;
            }
         


        }catch(Exception $e){
            session(['msg' => config('workflow.E2')]);
            ErrorLogger::logError($e->getMessage());
            return redirect()->back() ;
      }
    }

    //! update the restaurant data
    public function updateRestaurant(Request $req){
        
        $sRestId = $req->query('restId');
      
        $sRest =  RestaurantManagementModel::leftJoin('fuud_tags as tag', function ($join) {
                $join->whereRaw("FIND_IN_SET(tag.id, restaurants.tags)");
            })
            ->select(
                'restaurants.id',
                'restaurants.name',
                'restaurants.added_by',
                'restaurants.categoryid',
                'restaurants.categoryname',
                'restaurants.tags',
                'restaurants.shortdescription',
                'restaurants.description',
                'restaurants.location',
                'restaurants.address_1',
                'restaurants.address_2',
                'restaurants.city',
                'restaurants.state',
                'restaurants.docuntry',
                'restaurants.totfav',
                'restaurants.totbeen',
                'restaurants.tottry',
                'restaurants.pincode',
                'restaurants.phone',
                'restaurants.lat',
                'restaurants.lng',
                'restaurants.fblink',
                'restaurants.instalink',
                'restaurants.rating',
                'restaurants.totreviews',
                'restaurants.barcode',
                'restaurants.slug',
                'restaurants.createdon',
                'restaurants.updatedon',
                'restaurants.isactive',
                'restaurants.isexclusive',
                'restaurants.isperks',
                'restaurants.mainimg',
                'restaurants.subregion',
                'restaurants.use_third_party_check',
                'restaurants.use_third_party_book_url',
                'restaurants.updated_ip',
                'restaurants.updated_by',
                'restaurants.updated_by_name',
                'restaurants.added_by_super',
                'restaurants.deleted',
                'restaurants.created_at',
                'restaurants.updated_at',
                'restaurants.price',
                'restaurants.rating',
                'restaurants.rating_link',
                'restaurants.alternate_phone',     
                'restaurants.tagsId' ,       
                DB::raw('GROUP_CONCAT(tag.tag_name) as tagNames')
            )
            ->groupBy('restaurants.id',
                    'restaurants.name',
                    'restaurants.added_by',
                    'restaurants.categoryid',
                    'restaurants.categoryname',
                    'restaurants.tags',
                    'restaurants.shortdescription',
                    'restaurants.description',
                    'restaurants.location',
                    'restaurants.address_1',
                    'restaurants.address_2',
                    'restaurants.city',
                    'restaurants.state',
                    'restaurants.docuntry',
                    'restaurants.totfav',
                    'restaurants.totbeen',
                    'restaurants.tottry',
                    'restaurants.pincode',
                    'restaurants.phone',
                    'restaurants.lat',
                    'restaurants.lng',
                    'restaurants.fblink',
                    'restaurants.instalink',
                    'restaurants.rating',
                    'restaurants.totreviews',
                    'restaurants.barcode',
                    'restaurants.slug',
                    'restaurants.createdon',
                    'restaurants.updatedon',
                    'restaurants.isactive',
                    'restaurants.isexclusive',
                    'restaurants.isperks',
                    'restaurants.mainimg',
                    'restaurants.subregion',
                    'restaurants.use_third_party_check',
                    'restaurants.use_third_party_book_url',
                    'restaurants.updated_ip',
                    'restaurants.updated_by',
                    'restaurants.updated_by_name',
                    'restaurants.added_by_super',
                    'restaurants.deleted',
                    'restaurants.created_at',
                    'restaurants.updated_at',
                    'restaurants.price',
                    'restaurants.rating',
                    'restaurants.rating_link' ,
                    'restaurants.alternate_phone',  
                    'restaurants.tagsId' ,  
                    
            )
    
        ->where('restaurants.id', $sRestId)->get();

        $sGetCountryId = AuthenticationCustModel::where('cust_id' , (int)$sRest[0]['added_by'] )->select('cust_country_id')->first() ;


        
            //! fetch the country name with the shortname
            foreach ($sRest as $key => $value) {
                $sCuntShort = DB::table('countries')->whereRaw('LOWER(short_name) = ?', [strtolower($value['docuntry'])])->select('country_name')->first();
                if($sCuntShort){
                    $value['docuntry'] = $sCuntShort->country_name ;
                }
            }

        return view('update_restaurant',['formData' => $sRest   ,'rest_id' => $sRestId , 'ownerCountry' => $sGetCountryId ]) ;

    }

      //! fetch the images for the restaurant
      public function fetchRestaurantOtherImages(Request $req){

        try{
        
        $sRest = DB::table("{$this->sRestTab} as rest")
                ->leftJoin("{$this->RestImage} as img" , 'img.restroid' , '=' ,'rest.id')
                // ->where(function($query) {
                //     $query->where('added_by', session('customer_id'))
                //     ->orWhere('added_by', session('parent_id'));
                // })
                ->where('rest.id', $req->restid)
                ->select('rest.id' ,'rest.added_by'  , 'img.imgfile' , 'img.restroid')
                // ->groupBy('img.restroid')
                ->get();

                if($sRest){
                    return response()->json(['status' => true , 'imgfile' => $sRest]) ;
                }else{
                    return response()->json(['status' => false ,'error' => config('workflow.E1') ]) ;
                }

            }catch(Exception $e){
                // session(['msg' => config('workflow.E2')]) ;
                 ErrorLogger::logError($e->getMessage());
                 return response()->json(['status' => false ,  'error' => config('workflow.E2') ]) ;
                     
         }
                    
        
      }

    //! modify restaurant data 
    public function modifyRestaurantAllData(Request $req){
       

        
        try{

            $sGetParentId = session('customer_id') ;
            $sSuperAdded = 0 ;
            if(session('customer_type') ===  1 && $req->parentid ){
                $sGetParentId = $req->parentid ;
                $sSuperAdded = 1 ;
            }   

            //! get category name by id  
            $sCategoryId = implode(',',$req->categoryname) ;
            $sCategoryName = DB::table('category')->whereIn('id',$req->categoryname)->select('name')->pluck('name')->toArray();
            $sCategoryName = implode(',',$sCategoryName)   ;

             //! store tag id here            
            $sTagsId = implode(',',$req->tags) ;
            $sTags = DB::table('fuud_tags')->whereIn('id', $req->tags)->select('tag_name')->pluck('tag_name')->toArray();


            //! add the tags here
            $sAddNewTags = $req->use_AddNew_Tag_btn  ;
            $sAddNewTagInput = $req->use_add_new_tags  ;
            $sNewTagsId =  0 ;

            $tagsArray =  [] ;

            
            if(isset($req->use_add_new_tags)){
                $tagsArray =  explode(',', $sAddNewTagInput) ;

                // Trim whitespace from each element in the array
                $tagsArray = array_map('trim', $tagsArray);

            }

            
    
        
            $sRestId = $req->rest_id ;    
            //! insert the restaurant data 
           $sRestaurant =  RestaurantManagementModel::where('id' , $sRestId)->get();
           

           foreach ($sRestaurant as $sRest) {
           
            $sRest->name = $req->name ;
            // $sRest->added_by = session('customer_id');
            $sRest->phone = $req->phone ;
            $sRest->alternate_phone = isset($req->alternate_phone) ? $req->alternate_phone : "N/A" ;

            $sRest->categoryid = $sCategoryId ;
            $sRest->categoryname = $sCategoryName ;

            //! tags functioanlity here
            $sAllTagdId = trim($sTagsId) ;
            if(isset($sAddNewTags) &&  isset($sAddNewTagInput) ){

                foreach($tagsArray as $key => $val){
                    
                    $sTagAdd = new TagsManagerModel() ;
                    $sTagAdd->tag_name = $val ;
                    $sTagAdd->parentid = $sGetParentId ;
                    $sTagAdd->added_by_super  = 0 ;
                    $sResult = $sTagAdd->save() ;
                    $sNewTagsId = $sTagAdd->id ;

                    $sAllTagdId = trim($sAllTagdId) . ',' . $sNewTagsId ;
                    array_push($sTags, $val);
    

                }
            }

            //! store tagsid and tagsname
            $sRest->tags = implode(',', $sTags); 
            $sRest->tagsId = $sAllTagdId ;

            $sRest->shortdescription = $req->shortdescription ;
            $sRest->description = $req->description ;
            $sRest->location = $req->location ;
            $sRest->city = $req->restcity ;
            $sRest->state = $req->state ;
            // $sRest->docuntry = $req->docuntry ;
            $sRest->pincode = $req->pincode ;
            $sRest->lat = $req->lat ;
            $sRest->lng = $req->lng ;

            $sCuntShort = DB::table('countries')->whereRaw('LOWER(country_name) = ?', [strtolower($req->docuntry)])->select('short_name')->first();
            $sRest->docuntry = $sCuntShort->short_name ;
    

            //! addresses
            $sRest->address_1 = $req->address_1 ;
            $sRest->address_2 = isset($req->address_2) ? $req->address_2   :"N/A" ;
    
            //! check empty 
            $sRest->fblink = $req->fblink  ? $req->fblink : "N/A" ;
            $sRest->instalink = $req->instalink ? $req->instalink : "N/A" ;
            $sRest->barcode = $req->barcode  ? $req->barcode :"N/A" ;
            $sRest->rating = $req->rating ? $req->rating : 0.00 ;
            $sRest->totreviews = $req->totreviews ?  $req->totreviews : 0 ;
            $sRest->subregion = $req->subregion ?  $req->subregion : "N/A" ;
    
            $sRest->slug = $req->slug ? $req->slug : "N/A" ;
            $sRest->isactive =  $req->isactive   ? $req->isactive  :  1;
            $sRest->isexclusive = isset($req->isexclusive) ? $req->isexclusive : 0 ;
            $sRest->isperks = 1 ;

            $sRest->added_by = $sGetParentId  ;
            $sRest->added_by_super  = $sSuperAdded  ;






            //! update  ip and user id here
            $sRest->updated_by = session('customer_id');
            $sRest->updated_ip = $req->ip();
            

            if(session('parent_id') !== null && session('parent_id') ){
                //! get the updateby Name
                $sUserName = RestaurantUserModel::where('id' , session('customer_id'))->select('user_first_name' ,'user_last_name')->first() ;            
                $sRest->updated_by_name = $sUserName->user_first_name ." ".  $sUserName->user_last_name;
            }else{

                //! get the updateby Name
                $sCustName = AuthenticationCustModel::where('cust_id' , session('customer_id'))->select('cust_first_name' ,'cust_last_name')->first() ;            
                $sRest->updated_by_name = $sCustName->cust_first_name ." ".  $sCustName->cust_last_name;
            }

            
    
            $sRest->createdon = date('Y-m-d H:i:s');
            $sRest->updatedon = date('Y-m-d H:i:s');

                //! addd the third party if present
                if(isset($req->use_third_party_check) && isset($req->use_third_party_booking) && $req->use_third_party_booking !== "" ){
                    $sRest->use_third_party_check = 1 ;
                    $sRest->use_third_party_book_url = isset($req->use_third_party_booking) ? $req->use_third_party_booking : NULL ;

                    $sRest->booking_url = $req->use_third_party_booking ;
                }else{
                    $sRest->use_third_party_check = 0 ;
                    $sRest->use_third_party_book_url = NULL ;
                    $sRest->booking_url = config('workflow.booking_url') . "reservations/{$req->slug}" ;
                }

            
            if ($req->file('mainimg')) {
                $imageName = time()."_".$req->file('mainimg')->getClientOriginalName() ;
				
				    //! store the image to other locations
								$disk = 'restaurant';
								$directory = '';
								$uploadedFile = $req->file('mainimg');

								// $imageName = $uploadedFile->getClientOriginalName();
						$sUploaded = Storage::disk($disk)->putFileAs($directory, $uploadedFile, $imageName);

							$sConstructImgPath = 'resources/restaurant/' . $imageName ;
                
                // $sUploaded = $req->mainimg->move(public_path('restaurantImages'), $imageName);


                
                if( $sUploaded){
                    $sRest->mainimg = $sConstructImgPath ;
                }
                
            }

            
            //! add the google rating and price here
            $sRest->rating  = $req->rating2 ?  $req->rating2 : 0.0  ;
            $sRest->rating_link  = $req->rating_link ?  $req->rating_link : 'N/A'  ;

            $sRest->price  = $req->price ?  $req->price : 0  ;
            
            
            // //! save the form data
            $sResult = $sRest->update() ;
            
            if ($sResult) {
                if ($sRest->id) {
					if ($req->hasFile('imagefile')) {
						// dd($req->file('imagefile'));
						foreach ($req->file('imagefile') as $image) {
							
							// Generate a unique filename for each image
							$imagefileName = time() . "_" . $image->getClientOriginalName();

    							    //! store the image to other locations
								$disk = 'restaurant';
								$directory = '';
								$uploadedFile = $image;

								// $imageName = $uploadedFile->getClientOriginalName();
								$sUploaded = Storage::disk($disk)->putFileAs($directory, $uploadedFile, $imagefileName);

							$sConstructImgPath = 'resources/restaurant/' . $imagefileName ;
                

							// Check if the file was uploaded successfully
							if ($sUploaded) {
								// Insert the image details into the database
								DB::table($this->RestImage)->insert([
									'restroid' => $sRest->id,
									'imgfile' => $sConstructImgPath,
									'createdon' => now(),
								]);
							}
						}
					}

                    session(['msg' => config('workflow.S2')]);
                    return redirect()->back() ;
                    
                }
     
     
            }
            else{  
                session(['msg' => config('workflow.E1')]);
                return redirect()->back() ;
            }
         }
        }catch(Exception $e){
		//	echo  $e->getMessage();die;
                session(['msg' => config('workflow.E2')]);
                ErrorLogger::logError($e->getMessage());
                return  redirect()->back();
        
         }
        
    }

    //! check the slug existed 

    public function checkSlugExistedForRest(Request $req){
        
        try{
            $sSlug = $req->slugVal ;
            $sRest = isset($req->restid) ?  $req->restid :  0 ;
                
            $sRestSlug = RestaurantManagementModel::where('slug', trim($sSlug))  ;
            
            if($sRest > 0){
                $sRestSlug->where('id' ,'<>' , $sRestSlug) ;
            }
            $sRestSlug->get() ;
           // dd( $sSlug);
            if($sRestSlug->count() > 0){
                return response()->json(['is_existed' => true]) ;
            }else{
                return response()->json(['is_existed' => false]) ;
            }
        }catch(Exception $e){
            session(['msg' => 'Some Error Occured!!']);
          
            ErrorLogger::logError($e->getMessage());
            return  redirect()->back();
    
     }
    }


    //! restaurants info page
    public function openIndividualRestuarantPage(Request $req){

            try{
                $sFinalRestArray = [] ;

                //! get restaurant id 
                $sId = $req->query('restId') ;

                if(!$sId){
                    return redirect()->route('customer.admin_panel') ;
                }

                $sRest = RestaurantManagementModel::where('id'  , $sId)->first() ;
                
                //! get tags and categories
                $sGetCat = CategoryManagementModel::whereIn('id' , explode(',',$sRest->categoryid))->get() ;

                $sGetTag = TagsManagerModel::whereIn('id' , explode(',',$sRest->tagsId))->select('tag_name' ,'id as tagId')->get() ;


                //! ge tthe users marked list

                $sGetFavCount =  DB::table('wishlist')->where('restroid' , $sId )->count() ;
                
                $sGetFBeenCount =  DB::table('beenlist')->where('restroid' , $sId )->count() ;
                
                $sGetTryCount =  DB::table('gototrylist')->where('restroid' , $sId )->count() ;


                $sGetReviws = DB::table('restaurantreview')->select('rating' ,'comments')->where('restaurantid'  , $sId)->get() ;

                $sGetTotalBookings = DB::table("fuud_booking_management as bok")
                                    ->leftJoin("fuud_registered_users as user", 'user.reg_user_id', '=', 'bok.user_id')
                                    ->where('user.rest_id' , $sId)
                                    ->count() ;

                $sRestOtherImages =  DB::table($this->RestImage)->select('imgfile')->where('restroid'  , $sId)->get() ;
            


                
                $schedules = ShiftScheduleModel::with('timings')->where('restaurant_id' , $sId) ->get();

                //! table show all list
                $sGetTableList =  TableManagementModel::where('rest_id' , $sId)->count() ;

                //! menu
                $sMenuList = MenuModel::where('restroid' ,  $sId) ->get();


                    $sTimeArray = [] ;

                    if(count($schedules) > 0 ){
                        $sTimeArray = $schedules[0]->timings ;
                    }


                //! get total coupons applied 
                $sGetCoupApplied = DB::table('couponsuses')
                                    ->where('restroid', $sId)->count() ;

                

                $sRestData =  [
                    'wishCount' => $sGetFavCount ,
                    'beenCunt' => $sGetFBeenCount ,
                    'tryList' => $sGetTryCount ,
                    'category' => $sGetCat ,
                    'tagname' => $sGetTag ,
                    'restData'  => $sRest , 
                    'review' => $sGetReviws   ,
                    'timing'  =>  $sTimeArray ,
                    'couponsapplied' => $sGetCoupApplied ,
                    'totalBookingCount'  => $sGetTotalBookings ,
                    'allTablesList'  => $sGetTableList ,
                    'restOtherImages'  => $sRestOtherImages ,
                    'menu'  => $sMenuList ,
                ] ;



                return view('restaurant_info' , ['alldata' => $sRestData ]) ;
                
            }catch(Exception $e){
                // echo  $e->getMessage();die;
                session(['msg' => 'Some Error Occured!!']);
            
                ErrorLogger::logError($e->getMessage());
                return  redirect()->back();
        

        } 
    }


    //! remove the other image
    public function removeRestaurantOtherImage(Request $req){
              try{

                $sRestId = isset($req->rest_id) ?  (int)$req->rest_id :  0 ;
                $sImageName =  isset($req->img) ?  trim($req->img)  :  0 ;

                $sRestModel = DB::table('restaurantimages') ;

                if($sRestId > 0 && $sImageName != 0){
                    // dd($sRestId , $sImageName) ;
                    $sResult = $sRestModel->where('restroid' , $sRestId )->where('imgfile', $sImageName)->delete() ;


                    if($sResult){
                        return  response()->json(['status'=> true  , 'is_deleted' =>  true ]) ;
                    }else{
                        return  response()->json(['status'=> false , 'msg' => config('workflow.E!')]) ;
                    }
                }


         

                }catch(Exception $e){
                    ErrorLogger::logError($e->getMessage());
                    return  response()->json(['status'=> false , 'msg' => config('workflow.E2')]) ;


            } 
    }

    //! fetch restaurnt for coupon

       //! fetch all the restaurant data list 47
       public function fetchRestaurantForCoupon(Request $req){

        try{

            // Ensure that $cID is an array to handle multiple country IDs
            $cID = isset($req->country) ? (array)$req->country : [];
            
            // Explicitly cast $sAllCount to a boolean
            $sAllCount = filter_var($req->allCountry, FILTER_VALIDATE_BOOLEAN);
            
            $sCountry = DB::table('countries');
            
            if ($sAllCount) {
                // Fetch all countries
                $sResult = $sCountry->get();
                
                // Fetch all restaurants
                $sRest = RestaurantManagementModel::all();
            } else {
                // Fetch specific countries by IDs
                $sResult = $sCountry->whereIn('id', $cID)->get();
            
                if ($sResult->isNotEmpty()) {
                    $cNames = $sResult->pluck('short_name')->map(function ($name) {
                        return strtolower($name);
                    })->toArray();
            
                    // Fetch restaurants for the specific countries
                    $sRest = RestaurantManagementModel::whereIn(DB::raw('LOWER(docuntry)'), $cNames)
                        ->select('id', 'name')
                        ->orderBy('id', 'desc')
                        ->get();
                } else {
                    // If no countries are found, return an empty collection or handle the error appropriately
                    $sRest = collect();
                }
            }
            
            return $sRest;



        }catch(Exception $e){
            // echo $e->getMessage();die;

            ErrorLogger::logError($e->getMessage());
            return false  ;
    
        }
    }
}