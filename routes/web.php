<?php

use App\Http\Controllers\AdminPanelMainpage;
use App\Http\Controllers\AdsManagementController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\BookingManagemnet;
use App\Http\Controllers\CategoryManagement;
use App\Http\Controllers\CommunityPostController;
use App\Http\Controllers\CountryAddController;
use App\Http\Controllers\CouponsController;
use App\Http\Controllers\EndUserBookingController;
use App\Http\Controllers\ExcelSheetController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\RestaurantManagement;
use App\Http\Controllers\RestaurantUserController;
use App\Http\Controllers\ReviewManageController;
use App\Http\Controllers\TableManagement;
use App\Http\Controllers\ShiftTimeManagement;
use App\Http\Controllers\TagsManagerController;
use App\Http\Middleware\SanitizeInput;
use Illuminate\Support\Facades\Route;


// *================Login and Authentication ========================

Route::controller(AuthenticationController::class)->group(function(){
    Route::get('/', 'authLoginPage')->name('customer.login_page');

    Route::get('customer-new-register', 'authRegistrationPage')->name('customer.new_registration');
    Route::post('register-customer-data', 'registerCustomerData')->name('customer.register_data');
    Route::get('registration-otp', 'customerOtpVerification')->name('customer.registration_otp');
    Route::post('verify-registration-otp','verifyRegistrationOtp')->name('customer.verify_registration_otp');
    Route::post('login-with-credentails', 'loginWithCredentails')->name('customer.login_with_credentails');
    Route::get('logout-session', 'logoutSession')->name('customer.login_out_session');

    Route::post('update-profile-details-fields', 'updateProfileDetailsFields')->name('customer.update_profile_details_fields');
    Route::post('change-profile-image', 'changeCustomerProfileImage')->name('customer.change_profile_image');
    Route::post('change-emial-id-customer', 'changeCustomerEmail')->name('customer.update_email_id_details');
    Route::post('change-emial-orp-verification', 'changeEmailCustOTP')->name('customer.change_email_otp_verification');

    Route::post('validate-old-password', 'validateCustomerOldPassword')->name('customer.validate_old_password');
    Route::post('change-cust-password-request', 'changeCustomerpasswordRequest')->name('customer.change_cust_password_request');

    //! owner func starts here
    Route::get('owner-new-registration', 'authRegistrationOwnerPage')->name('customer.new_owner_registraion');
    Route::post('create-restaurant-owner', 'registerCustomerData')->name('customer.create_restaurant_owner');
    Route::get('view-owner-list', 'openOwnerListPage')->name('customer.view_owner_list');
    Route::get('fetch-restaurant-owner-list', 'fetchRestOwnerList')->name('customer.fetch_restaurant_owner_list');
    Route::post('remove-restaurant-owner-data', 'removeRestaurantOwnerData')->name('customer.remove_restaurant_owner_data');
    Route::get('update-owner-detail', 'updateOwnerDetail')->name('customer.update_owner_detail');
    Route::post('modify-owner-detail', 'modifyOwnerDetails')->name('customer.modify_owner_detail');

    
    // Route::post('change-cust-password-request', 'changeCustomerpasswordRequest')->name('customer.change_cust_password_request');

})->middleware(SanitizeInput::class);



Route::get('open-customer-account', [AuthenticationController::class ,'openCustomerAccounts'])->name('customer.open_customer_account_details')->middleware(SanitizeInput::class);

// *================ Login and Authentication End Here ==================

// *================Admin Panel Main Page ========================
Route::get('fuud-panel', [AdminPanelMainpage::class ,'admiPanelMainPage'])->name('customer.admin_panel')->middleware(SanitizeInput::class);
Route::get('get-total-vists-months', [AdminPanelMainpage::class ,'getTotalVistsMonths'])->name('admin.get_total_vists_months')->middleware(SanitizeInput::class);
Route::get('get-vists-current-months', [AdminPanelMainpage::class ,'getVistsCurrentMonths'])->name('admin.get_vists_current_months')->middleware(SanitizeInput::class);

// *================Admin Panel Main Page End Here==================



//!  remove the session
Route::post('remove-session-messages', [ AuthenticationController::class ,'removeSessionMessages'])->name('sess.remove-session-messages')
->middleware(SanitizeInput::class);

//! end session



// *================ restaurant configuration ========================

Route::controller(RestaurantManagement::class)->group(function(){


    Route::get('add-customer-restaurant', 'addCustomerRestaurant')->name('rest.add_restaurant');

    
    // Route::get('fetch-restaurant-category', 'fetchRestaurantCategory')->name('rest.fetch_restaurant_category')
    // ;
    
    Route::post('register-restaurant-data', 'registerRestaurantData')->name('rest.register_restaurant_data')
    ;
    
    Route::get('view-restaurant-list', 'viewRestaurantList')->name('rest.view_restaurant_list')
    ;
    
    Route::get('fetch-restaurant-list', 'fetchRestaurantList')->name('rest.fetch_restaurant_list')
    ;
    
    Route::post('remove-restaurant-data', 'removeRestaurantData')->name('rest.remove_restaurant_data')
    ;
    
    Route::get('update-restaurant', 'updateRestaurant')->name('rest.update_restaurant')
    ;


    Route::get('check-slug-existed', 'checkSlugExistedForRest')->name('rest.check_slug_existed')
    ;


    

    Route::post('modify-restaurant-datas', 'modifyRestaurantAllData')->name('rest.modify_restaurant');
    Route::get('fetch-restaurant-other-images', 'fetchRestaurantOtherImages')->name('rest.fetchRestaurantOtherImages');
    Route::get('restaurant-view-info', 'openIndividualRestuarantPage')->name('rest.individual_restuarant_info_page');

    Route::post('remove-restaurant-other-image', 'removeRestaurantOtherImage')->name('rest.remove_restaurant_other_image');

        
    Route::get('fetch-restaurant-for-coupons', 'fetchRestaurantForCoupon')->name('rest.fetch_restaurant_for_coupons');

})->middleware(SanitizeInput::class);



// Route::post('modify-restaurant-data', 'modifyRestaurantData')->name('testRouter') ;
    


// *=============== restaurant configuration end here ==================


// *=============== table configuration  ==========================

Route::controller( TableManagement::class)->group(function(){

Route::get('add-tables', 'addRestaurantTables')->name('tab.add_tables') ;
Route::post('register-table-data', 'registerTableData')->name('tab.register_table_data');
Route::get('genrate-table-uniqueId', 'autoGenerateTabUniqueId')->name('tab.genrate_table_uniqueId');
Route::get('view-table-list', 'viewTableList')->name('tab.view_table_list');
Route::get('fetch-table-list', 'fetchTableList')->name('tab.fetch_table_list');
Route::post('remove-table-data', 'removeTableList')->name('tab.remove_table_data');
Route::get('update-table', 'updateTable')->name('tab.update_tables');
Route::post('modify-restaurant-data', 'modileTableData')->name('tab.modify_table_data');
Route::get('fetch-available-tables', 'fetchAvailableTableForBooking')->name('tab.fetch_available_tables_rest');

Route::get('open-table-space-management', 'openTableSpaceManagement')->name('tab.open_table_space_management');
Route::post('update-restaurant-busy-seats', 'updateRestBusySeats')->name('tab.update_restaurant_busy_seats');

})->middleware(SanitizeInput::class);


// *=============== table configuration end here ==================



// *=============== time management configuration  ==========================

Route::controller(ShiftTimeManagement::class)->group(function(){

    Route::get('add-open-hours', 'addRestaurantOpenHours')->name('time.add_open_hours') ;
    Route::post('register-shiftTiming-data','registershiftTimingData')->name('time.register_shiftTiming_data') ;
    Route::get('view-Available-time','viewAvailableTime')->name('time.view_aval_time') ;
    Route::get('fetch-avail-time','fetchAvailableTime')->name('time.fetch_avail_time') ;
    Route::get('fetch-restaurants-timeMapping','fetchRestaurantTimeMapping')->name('time.fetch_restaurants_timeMapping') ;
    Route::post('remove-restaurants-timeMapping','removeRestaurantTimeMapping')->name('time.remove_restaurant_time_mapping') ;
    Route::get('update-open-hours', 'updateOpenHours')->name('time.update_open_hours');
    Route::post('modify-restaurant-timeMapping', 'modifyRestaurantTimeMapping')->name('time.modify_restaurant_timeMapping');
    
    Route::get('fetch-timeslot-restaurant', 'fetchTimeSlotForRestaurant')->name('time.fetch_timeslot_restaurant');
    Route::get('add-slots-time', 'addSlotsForTimePage')->name('time.add_slots_time');
    Route::post('add-bussiness-hours-slot', 'addBussinessHoursSlot')->name('time.add_bussiness_hours_slot');
    Route::get('fetch-bussiness-horus', 'fetchBussinessHorus')->name('time.fetch_added_bussiness_horus');
    Route::post('remove-bussiness-hours-day', 'removeBussinessHoursForDay')->name('time.remove_bussiness_hour_for_day');

    Route::get('fetch-rest-booking-dateslot',  'fetchReservDataWithSlug' )->name('time.fetch_rest_booking_dateslot');
    // time.remove_slot_time_for_day

})->middleware(SanitizeInput::class);


// *=============== time management configuration  ==========================



// *=============== booking management configuration  =================================

Route::controller(BookingManagemnet::class)->group(function(){

    Route::get('open-bookings', 'openCustomerBookingForm')->name('book.open_customer_booking_form') ;
    Route::get('add-user-booking', 'addUserBookingForm')->name('book.add_user_bookings') ;
    Route::post('book-table-user-guest', 'bookTableUserGuests')->name('book.book_table_user_guest') ;
    Route::get('view-booking-list', 'viewBookingList')->name('book.view_bookings_list') ;
    Route::get('fetch-booking-list-details', 'fetchBookingListDetails')->name('book.fetch_booking_list_details') ;
    Route::post('remove-booked-table-data', 'removeBookedTableData')->name('book.remove_booked_table_data') ;
    Route::get('check-registered-user-email', 'checkRegisteredUserEmail')->name('book.check_registered_user_email') ;
    Route::get('search-user-by-order-email', 'searchEnUserOrderAndEmail')->name('book.search_user_by_order_id') ;
    Route::get('view-enduser-boooking-list', 'viewEndUserBookingList')->name('book.view_enduser_bookings_list') ;
    Route::get('fetch-enduser-boooking-list', 'fetchEndUserBookingList')->name('book.fetch_enduser_bookings_list') ;

    //! fetch the list here
    Route::get('end-user-explore-restaurant', 'fetchEnduserRestaurantList')->name('book.end_user_rest_list') ;
    Route::get('end-user-explore-info', 'showEndUserInfoDetails')->name('book.end_user_explore_info') ;
    
    Route::get('view-guestuser-boooking-list', 'viewUserUserBookingList')->name('book.view_guestuser_bookings_list') ;
    Route::get('view-restaurant-all-bookings', 'viewRestaurantAllBookingList')->name('book.fetch_restaurant_all_booking_list') ;
    Route::get('view-users-marked-restaurant', 'viewUserMarkedRestaurants')->name('book.restaurant_all_marked_users') ;

    Route::get('restaurant-marked-users-list', 'fetchRestaurantAllMarkedList')->name('book.restaurant_marked_details_by_user') ;

    Route::get('view-users-booking-detail', 'viewUserBookingDetail')->name('book.user_booking_details') ;
    
    
    Route::post('send-users-invoice-email', 'sendInvoiceEmailUser')->name('book.send_invoice_email_user') ;

})->middleware(SanitizeInput::class);


// *=============== booking management configuration  end here==========================


// *=============== Category management configuration  starts here======================
   Route::controller(CategoryManagement::class)->group(function(){

    Route::get('open-category-management' ,'OpenCategoryManagementPage')->name('catg.open_category_management') ;
    Route::post('add-category-list' ,'addCategoryByCustomer')->name('catg.add_category_list') ;
    Route::get('fetch-category-list' ,'fetchCategoryList')->name('catg.fetch_category_list') ;
    Route::get('remove-category-name' ,'removeCategoryName')->name('catg.remove_category_name') ;
    Route::post('modify-category-data' ,'modifyCategoryData')->name('catg.modify_category_data') ;
    Route::get('check-duplicate-category' ,'checkDuplicateCategory')->name('catg.check_duplicate_category') ;

    
   })->middleware(SanitizeInput::class) ;


// *=============== Category management configuration  end here==========================


// *=============== restaurant user configuration  starts here======================
   Route::controller(RestaurantUserController ::class)->group(function(){

    Route::get('add-restaurant-user' ,'openRestauratnUserPage')->name('user.add_restaurant_users') ;
    Route::get('fetch-user_type_roles' ,'fetchUserTypeRoles')->name('user.fetch_user_type_roles') ;
    Route::post('register-restaurant-user-data' ,'registerRestUserData')->name('user.register_restaurant_user_data') ;
    Route::get('view-restaurant-users' ,'viewRestaurantUsers')->name('user.view_restaurant_users') ;
    Route::get('fetch-rest-users-list' ,'fetchRestuserList')->name('user.fetch_restUser_list') ;
    Route::post('remove-rest-users-list' ,'removeRestUSerData')->name('user.remove_rest_user_data') ;
    Route::get('update-restaurant-user' ,'updateRestaurantUser')->name('user.update_restaurant_user_data') ;
    Route::post('modify-restaurant-user' ,'modifyRestaurantUser')->name('user.modify_restaurant_user_data') ;
    Route::get('open-user-account' ,'openUserAccountDetails')->name('user.open_restuser_account_details') ;
    Route::post('update-rest-user-details' ,'modifyRestUserSelfDetails')->name('user.update_restuser_details_fields') ;

    Route::get('validate-old-password', 'validateUserOldPassword')->name('user.validate_old_password');
    Route::post('change-user-password-request', 'changeUserpasswordRequest')->name('user.change_user_password_request');
    
    Route::post('change-user-profile-image', 'changeUserProfileImage')->name('user.change_user_profile_image');
    
   })->middleware(SanitizeInput::class) ;


// *=============== restaurant user configuration  end here==========================



// *=============== excel management configuration  starts here==========================


Route::controller(ExcelSheetController::class)->group(function(){

    Route::get('export-Boking-List', 'exportBookingListData')->name('excel.exportBookingListData') ;
    Route::get('export-restauratn-all-booking-List', 'exportAllBookingList')->name('excel.exportAllBookingRestData') ;

    //! for the end user list
    Route::get('export-end-user-list', 'exportEndUserDetails')->name('excel.exportEndUserData') ;


})->middleware(SanitizeInput::class);


// *=============== excel management configuration  end here=============================

// *=============== End user booking configuration  starts here==========================


Route::controller(EndUserBookingController::class)->group(function(){

    Route::get('/reservations/{dynamicSegment}',  'endUserOpenBookingPage')->name('reserv.reservstions_for_restslug');
    Route::post('fetch-reserv-with-slug',  'fetchReservDataWithSlug')->name('reserv.fetch_reserve_details_with_slug');
    Route::get('reservations-booking-successful',  'showEndUserSuccessfullPage')->name('reserv.booking_successfull_end_user');
    Route::get('fetch-restaurant-using-slug',  'fetchRestaurantDataUsingSlug')->name('reserv.fetch_rest_using_slug');
    Route::get('check-end-user-registration'  ,'checkRegisteredEndUserEmail')->name('reserv.check_end_user_registration') ;
    // Route::get('fetch-available-eats-end-user', 'fetchAvailableTableForBooking')->name('tab.fetch_available_seats_end_user');

    // http://localhost:8000/fuud-admin-panel/reservations/orm
})->middleware(SanitizeInput::class);





//! extra fucntions called  add the booking controller here
Route::get('fetch-available-eats-end-user', [TableManagement::class ,'fetchAvailableTableForBooking' ])->name('tab.fetch_available_seats_end_user');
Route::post('book-end-user-guest',[BookingManagemnet::class , 'bookTableUserGuests' ])->name('reserv.book_enduser_guest') ;




// *=============== End user booking configuration  end here=============================


// *=============== Coupons  configuration start here===================================



Route::controller(CouponsController::class)->group(function(){
    Route::get('add-coupons-restaurants' ,'openCouponAddPage')->name('coupon.open_coupon_management') ;
    Route::get('view-coupons-restaurants' ,'viewAllCouponsList')->name('coupon.view_all_coupons') ;
    Route::post('register-coupons-restaurants' ,'registerCouponsRestaurantData')->name('coupon.register_coupon_restaurants') ;
    Route::get('fetch-all-coupons-list' ,'fetchAllCouponsList')->name('coupon.fetch_coupons_list') ;
    Route::post('remove-coupons-for-restaurant' ,'removeCouponForRestaurant')->name('coupon.remove_coupon_for_restaurant') ;
    Route::get('update-coupon-data' ,'updateSingleCouponData')->name('coupon.update_coupon_data_single') ;
    Route::post('modify-coupon-sinlge-data' ,'modifySingleCouponData')->name('coupon.modify_coupon_restaurants') ;
    Route::get('fetch-restaurant-coupons' ,'fetchMappedRestuarants')->name('coupons.fetch_mapped_restaurants_coupons') ;

    Route::get('view-coupon-users-list' ,'viewCouponUsersList')->name('coupons.view_coupons_usage_user') ;
    Route::get('fetch-coupons-users-usage' ,'fetchCouponsListForUsers')->name('coupons.fetch_coupons_users_usage') ;
    
    
    
})->middleware(SanitizeInput::class);




// *=============== Coupons configuration end here======================================


// *=============== Push Notification  configuration start here=========================
Route::controller(PushNotificationController::class)->group(function(){
    
    Route::get('new-push-notification', 'openNewNotification' )->name('push.open_new_push_notification') ;
    Route::post('get-fcm-notification-token', 'getFCMNotificationToken' )->name('push.get_fcm_notification_token') ;
    Route::post('send-push-notification-users', 'sendPushNotificationToSelected' )->name('push.send_push_notification_to_users') ;

    Route::get('view-added-notification-list', 'viewAddedNotificationList' )->name('push.view_added_notification_list') ;

    Route::get('fetch-added-notification-list', 'fetchAddedNotificationList' )->name('push.fetch_added_notification_list') ;
    
    Route::post('remove-added-push-notification-data', 'removeAddedNotificationList' )->name('push.remove_saved_push_notification') ;
    Route::get('trigger-added-push-notification-again', 'triggerNotificationAgain' )->name('push.trigger_saved_notfication_again') ;

    Route::get('fetch-enduser-unique-email', 'fetchEndUSeruniqueEmails' )->name('push.fetch_enduser_unique_emails') ;

    
    
})->middleware(SanitizeInput::class);





// *=============== Push Notification  configuration end here=========================


// *=============== smart ads  configuration start here=========================
Route::controller(AdsManagementController::class)->group(function(){
    
    Route::get('view-created-ads', 'openNewNotification' )->name('ads.open_ads_view') ;
    Route::get('create-ads-maanger', 'openCreateAdsManagerPage' )->name('ads.create_new_ads_page') ;
    Route::post('register-new-created-ad', 'registerNewCreatedAds' )->name('ads.register_newly_created_ads') ;
    Route::post('remove-ad-data', 'removeAdsData' )->name('ads.remove_ads_data') ;
    Route::get('fetch-all-ads-data', 'fetchAllAdsData' )->name('ads.fetch_all_ads_data') ;

    Route::get('update-ads', 'updateAdpageOpen' )->name('ads.update_ads') ;
    Route::post('modify-ad-data', 'modifyAdsData' )->name('ads.modify_ad_data') ;
    Route::post('modify-ad-data', 'modifyAdsData' )->name('ads.modify_ad_data') ;
    Route::post('enable-disabled-ad', 'enbalDisabledAds' )->name('ads.disabled_enabled_functioanlity') ;
    Route::get('get-ads-mapped-restaurants', 'getAllMappedRestuarants' )->name('ads.getMappedAdsRetaurant') ;

    

})->middleware(SanitizeInput::class);





// *=============== smart ads  configuration end here=========================




// *=============== tags  configuration start here=========================
Route::controller(TagsManagerController::class)->group(function(){
    
    Route::get('open-tags-manager', 'openTagsManager' )->name('tags.open_tags_manager') ;
    Route::get('check-duplicate-tags', 'checkDuplicateTags' )->name('tags.check_duplicate_tags') ;
    Route::post('add-tags-name', 'addTagsManagerData' )->name('tags.add_tags_name') ;

    Route::get('fetch-tags-list', 'fetchTagsList' )->name('tags.fetch_tags_list') ;
    Route::post('modify-tag-data', 'modifyTagData' )->name('tags.modify_tag_data') ;
    Route::get('remove-tag-name' ,'removeTagName')->name('tags.remove_tags_name') ;
    
})->middleware(SanitizeInput::class);





// *=============== tags  configuration end here=========================




// *=============== reviews  configuration start here=========================
Route::controller(ReviewManageController::class)->group(function(){
    
    Route::get('create-new-review', 'openNewReviewPage' )->name('review.create_new_review') ;
    Route::get('view-all-reviews', 'viewReviewListPage' )->name('review.view_review_all_list') ;
    Route::get('fetch-all-reviews', 'fetchReviewForAllRestaurant' )->name('review.fetch_reviews_for_restaurant') ;

    Route::post('freeze-unfreeze-reviews', 'freezeUnfreezeFunctioanlity' )->name('review.freeze_unfreeze_functioanlity') ;
    Route::post('register-restaurant-review', 'registerRestaurantReview' )->name('review.register_review_data') ;
    
})->middleware(SanitizeInput::class);


// *=============== reviews  configuration end here=========================



// *=============== community  configuration start here=========================
Route::controller(CommunityPostController::class)->group(function(){
    
    Route::get('view-community-posts', 'viewCommunityPostsUsers' )->name('comm.view_community_posts') ;
    Route::get('view-all-community-post', 'fetchAllCommunityPosts' )->name('comm.fetch_all_community_post') ;
    Route::get('single-community-post', 'showSingleCoomunityPost' )->name('comm.single_community_post') ;
    Route::post('community-post-reply', 'saveComunityPostReply' )->name('comm.community_post_reply') ;
    Route::post('remove-community-post', 'removeComunityPost' )->name('comm.remove_community_post') ;
    Route::post('remove-community-replies', 'removeComunityPostReply' )->name('comm.remove_community_reply') ;
    

    
})->middleware(SanitizeInput::class);


// *=============== reviews  configuration end here=========================



// *=============== PDF  configuration start here=========================

Route::controller(PDFController::class)->group(function(){
    
    Route::get('booking-invoice-pdf', 'printUserInvoice' )->name('pdf.invoice_pdf') ;
    
})->middleware(SanitizeInput::class);



// *=============== PDF  configuration ends here=========================





// *=============== country  configuration start here=========================

Route::controller(CountryAddController::class)->group(function(){
    
    Route::get('manage-countries', 'openCountryManager' )->name('country.open_country') ;
    Route::post('add-country-name', 'addCountryNames' )->name('country.add_country_names') ;
    Route::get('check-countries-duplicate', 'checkDuplicateCountry' )->name('country.check_duplicate_country') ;

    Route::get('fetch-countries-list', 'fetchCountryList' )->name('country.fetch_country_list') ;
    Route::get('remove-countries-list', 'removeCountryList' )->name('country.remove_country_name') ;
    Route::post('modify-countries-list', 'modifyCountryData' )->name('country.modify_country_data') ;

    Route::get('fetch-owner-countries-list', 'fetchSelectedOwnerCountry' )->name('country.fetch_owners_country') ;
    
    
})->middleware(SanitizeInput::class);



// *=============== country  configuration ends here=========================


// *=============== country  configuration start here=========================

Route::controller(MenuController::class)->group(function(){
    
    Route::get('menu-upload-maanger', 'openMenuManager' )->name('menu.menu_upload_manager') ;
    Route::post('upload-restaurant-menu', 'uploadRestaurantMenu' )->name('menu.upload_restaurant_menu') ;
    Route::get('view-restaurant-menu', 'viewRestaurantMenu' )->name('menu.view_restaurant_menu_list') ;
    Route::get('fetch-restaurant-menu', 'fetchRestaurantMenu' )->name('menu.fetch_menu_list') ;
    Route::post('menu-restaurant-menu', 'menuRestaurantMenu' )->name('menu.remove_menu_data') ;
    Route::get('download-restaurant-menu-file', 'downloadRestMenuFile' )->name('menu.download_restaurant_file') ;

    
    
})->middleware(SanitizeInput::class);



// *=============== country  configuration ends here=========================

