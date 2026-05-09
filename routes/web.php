<?php

use App\Http\Controllers\admin\admin_ctrl;
use App\Http\Controllers\admin\shipping_ctrl;
use App\Http\Controllers\Auth\auth_ctrl;
use App\Http\Controllers\Localization\Localization_ctrl;
use App\Http\Controllers\user\shippingCtrl;
use App\Http\Controllers\user\user_ctrl;
use Illuminate\Support\Facades\Route;



Route::fallback(function () {

    return view('user_pages/errors-404');
});
//localization 
Route::get("locale/{locale}", [Localization_ctrl::class, "setLang"])->name('setLang');
//login and register routes and email verfication and logout
//***login page***
Route::get('/signin', [auth_ctrl::class, 'login_page'])->name('login_page');
//***register page***
Route::get('/register', [auth_ctrl::class, 'register_page']);
//***register function***
Route::post('/registertion', [auth_ctrl::class, "signup"])->name('registertion');
//***vrefication email page***
Route::get('/activate_page', [auth_ctrl::class, 'activate_page']);
//*** vrefication email function***
Route::post('/check/code', [auth_ctrl::class, 'activate_email']);
//***loginfunction***
Route::post('/login', [auth_ctrl::class, 'login'])->name('login');
//*** logout function ***/
Route::get('/logout', [auth_ctrl::class, 'logout_fun'])->name('logout');

//end login and register routes

//user page
Route::get('/',[user_ctrl::class,'index']);
//cars 
Route::get('/cars',[user_ctrl::class,'car_shop']);
//car/filter
Route::post('/car/filter',[user_ctrl::class,'handleFilter']);
//cars/search
Route::post('/cars/search',[user_ctrl::class,'search']);

//sort function
   Route::get('/search/sortby_newest',[user_ctrl::class,'sort_by_newest']);
   Route::get('/search/sortby_oldest',[user_ctrl::class,'sortby_oldest']);
   Route::get('/search/sortby_price_low',[user_ctrl::class,'sortby_price_low']);
   Route::get('/search/sortby_price_high',[user_ctrl::class,'sortby_price_high']);
    //confegrationn filter
   Route::get('/Confegration/search/sortby_newest/{brand_id}',[user_ctrl::class,'sort_by_newest_Confegration']);
   Route::get('/Confegration/search/sortby_oldest/{brand_id}',[user_ctrl::class,'sortby_oldest_Confegration']);
   Route::get('/Confegration/search/sortby_price_low/{brand_id}',[user_ctrl::class,'sortby_price_low_Confegration']);
   Route::get('/Confegration/search/sortby_price_high/{brand_id}',[user_ctrl::class,'sortby_price_high_Confegration']);
    //V-Room filter
    Route::get('/V-Room/search/sortby_newest',[user_ctrl::class,'sort_by_newest_V_Room']);
    Route::get('/V-Room/search/sortby_oldest',[user_ctrl::class,'sortby_oldest_V_Room']);
    Route::get('/V-Room/search/sortby_price_low',[user_ctrl::class,'sortby_price_low_V_Room']);
    Route::get('/V-Room/search/sortby_price_high',[user_ctrl::class,'sortby_price_high_V_Room']);
    //Immediately filter
        Route::get('/Immediately/search/sortby_newest',[user_ctrl::class,'sort_by_newest_Immediately']);
        Route::get('/Immediately/search/sortby_oldest',[user_ctrl::class,'sortby_oldest_Immediately']);
        Route::get('/Immediately/search/sortby_price_low',[user_ctrl::class,'sortby_price_low_Immediately']);
        Route::get('/Immediately/search/sortby_price_high',[user_ctrl::class,'sortby_price_high_Immediately']);
//confegration list
   Route::get('/Confegration',[user_ctrl::class,'config_page']);
   Route::get('/Confegration/Cars/{encrypted_id}', [user_ctrl::class, 'confegration_cars']);
//V-Room
    Route::get('/V-Room',[user_ctrl::class,'V_Room_list']);
//confeg car details 
    Route::get('/Confegration/Car/Details/{encrypted_id}', [user_ctrl::class, 'confeg_car_details']);
//V-Room car details 
    Route::get('/V-Room/Car/Details/{encrypted_id}', [user_ctrl::class, 'V_Room_car_details']);
//Immediately car details 
    Route::get('/Immediately/Car/Details/{encrypted_id}', [user_ctrl::class, 'Immediately_car_details']);
// Immediately
    Route::get('/Immediately', [user_ctrl::class, 'immdtaly_list']);
//complete order page 
    Route::get('/Complete/orders/{encrypted_id}', [user_ctrl::class, 'complete_order'])->middleware('auth');
//complete order page 
    Route::get('/Complete/orders/Confegratin/{encrypted_id}', [user_ctrl::class, 'complete_confegrayion_order'])->middleware('auth');
//complete order page 
    Route::post('/Send/Data/Confegratin', [user_ctrl::class, 'complete_confegrayion_order_function'])->middleware('auth');
//save Confegration PDF
    Route::post('/Send/Data',[user_ctrl::class,'savePDF']);
//save Immediately order data
    Route::post('/Save/Immediately/Data',[user_ctrl::class,'Immediately_orders']);
//Save/Inquiry/Data'
    Route::post('Save/Inquiry/Data',[user_ctrl::class,'inquiry_order']);
//personal_data_from_for_vroom_car
    Route::get('/Reserve/Car/Steps/{encrypted_id}',[user_ctrl::class,'personal_data_from_for_vroom_car']);
//vroom_orders
    Route::post('/Reserve/Car/Step/one',[user_ctrl::class,'vroom_orders']);
//after_sales_orders
    Route::post('/After/Sales/Order',[user_ctrl::class,'after_sales_orders']);
//contact page
    Route::get('/Contact US',[user_ctrl::class,'contact_page']); 
    Route::post('/contact/from',[user_ctrl::class,'sendEmail']);
//user Profile
    Route::get('/My/Profile',[shippingCtrl::class,'userProfile']);
    //shipping item details
    Route::get('/Shipping/Details/{shipping_item_id}',[shippingCtrl::class,'shippingDetails']);
    Route::post('/add/shipping/document',[shippingCtrl::class,'AddshipmentDocument']);
    //reset password
    Route::get('/password/reset', [auth_ctrl::class,'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [auth_ctrl::class,'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/page/{token}', [auth_ctrl::class,'showResetForm'])->name('password.reset');
    Route::post('password/update', [auth_ctrl::class,'reset'])->name('password.update');

//admin routes 
Route::group(['middleware' => ['isAdmin'], 'prefix' => 'admin'], function () {
    //routes_old_vesion
        //admin main page
        Route::get('/dashboard',[admin_ctrl::class,'index'])->name('dashboard');
        //stafPage
        Route::get('/dashboard/staff',[admin_ctrl::class,'stafPage']);
        //confegration list
        Route::get('/configratin/list',[admin_ctrl::class,'confeg_list']);
        //Brand list
        Route::get('/Brand/list',[admin_ctrl::class,'Brand_list']);
        //add new brand in conferation part
        Route::post('/add/new/brand',[admin_ctrl::class,'add_new_brand'])->name('add_new_brand');
        //edite brand info
        Route::post('/edite/brand',[admin_ctrl::class,'edite_brand'])->name('edite_brand');
        //delete brand 
        Route::get('/delete/brand/{encrypted_id}', [admin_ctrl::class, 'delete_brand'])->name('delete');
        //car list 
        Route::get('/cars/list', [admin_ctrl::class, 'cars_list'])->name('cars_list');
        //add new car 
        //car info
        Route::get('/car/info/{encrypted_car_id}', [admin_ctrl::class, 'car_info'])->name('edite_car');
        //login history
        Route::get('/login/info', [admin_ctrl::class, 'login_history']);
        Route::get('/add/new/car', [admin_ctrl::class, 'add_new_cars'])->name('add_new_cars');
        //add/new/car/function
        Route::post('/add/new/car/info', [admin_ctrl::class, 'add_new_car_function'])->name('add_new_car_function');
        //DELETE CAr 
        Route::get('/delete/car/{encrypted_id}', [admin_ctrl::class, 'delete_car'])->name('delete_car');
        //eidte car info
        Route::get('/car/edite/info/{encrypted_id}', [admin_ctrl::class, 'edite_car'])->name('edite_car');
        //edite car info 
        Route::post('/edite/car/info', [admin_ctrl::class, 'edite_car_function'])->name('edite_car_function');
        //delete image of sfrom car images 
        Route::get('/delet_image/{encrypted_id}',[admin_ctrl::class,'delete_product_fun']);
        //user_list
        Route::get('/User/List',[admin_ctrl::class,'user_list']);
        //user_details
        Route::get('/user/details/{encrypted_id}',[admin_ctrl::class,'user_details']);
        //delete_user
        Route::get('/User/Delete/{encrypted_id}',[admin_ctrl::class,'delete_user']);
        //send_email_from
        Route::get('/Send/Email/{encrypted_id}',[admin_ctrl::class,'send_email_from']);
        Route::post('/Send/new/email', [admin_ctrl::class, 'send_email_function'])->name('Send_email_fun');
        Route::get('/Mails/Reports',[admin_ctrl::class,'mails_report_Page']);
        Route::get('/delete/mail/{id}', [admin_ctrl::class, 'delete_mail']);
        //confegration Order
        Route::get('/Confegration/Order',[admin_ctrl::class,'confegration_orders_list']);
        //immedatly_orders_list
        Route::get('/Immedatly/Order',[admin_ctrl::class,'immedatly_orders_list']);
        //immedatly_orders_list
        Route::get('/Confegrations/Order/Data',[admin_ctrl::class,'confegrations_orders_list']);
        //V-Room orders
        Route::get('/V-Room/Order',[admin_ctrl::class,'VRoom_orders_list']);
        //Inquiry Request
        Route::get('/Inquiry/Request',[admin_ctrl::class,'inquiry_orders_list']);
        //after_sales_services_orders_list
        Route::get('/After/Sales/Services',[admin_ctrl::class,'after_sales_services_orders_list']);
        //Immediately_orders_details
        Route::get('/Immediately/Order/Details/{encrypted_order_id}',[admin_ctrl::class,'Immediately_order_details']);
        //Confegration_orders_details
        Route::get('/Confegration/Order/Details/{encrypted_order_id}',[admin_ctrl::class,'confeg_order_details']);
        //change/in/immedatily/order/status
        Route::post('/change/in/status',[admin_ctrl::class,'change_Immediately_order_in_status']);
        //change/in/immedatily/order/status
        Route::post('/change/in/order/status',[admin_ctrl::class,'change_confegration_order_in_status']);
        //change/in/confegration/order/status
        Route::post('/change/in/Confegration/status',[admin_ctrl::class,'change_confegration_orders_in_status']);
        //change/in/v-room/order/status
        Route::post('/change/in/V-Room/status',[admin_ctrl::class,'change_vRoom_orders_in_status']);
        //V-Room_orders_details
        Route::get('/V-Room/Order/Details/{encrypted_order_id}',[admin_ctrl::class,'vRoom_order_details']);
        //change/in/Inquiry/order/status
        Route::post('/change/in/Inquiry/status',[admin_ctrl::class,'change_Inquiry_in_status']);
        //Inquiry_orders_details
        Route::get('/Inquiry/Order/Details/{encrypted_order_id}',[admin_ctrl::class,'Inquiry_orders_details']);
        //Inquiry_orders_details
        Route::get('/Service/Order/Details/{encrypted_order_id}',[admin_ctrl::class,'Service_orders_details']);
        //change/in/Service/order/status
        Route::post('/change/in/Service/status',[admin_ctrl::class,'change_Service_in_status']);
        //delete configration order
        Route::get('/Delete/confegration/Order/{encrypted_order_id}',[admin_ctrl::class,'delete_confg_order']);
        //delete immedatily order
        Route::get('/Delete/Immedatily/Order/{encrypted_order_id}',[admin_ctrl::class,'delete_Immediately_order']);
        //delete immedatily order
        Route::get('/Delete/Confegration/Data/{encrypted_order_id}',[admin_ctrl::class,'delete_confegr_order']);
        //delete V Room order
        Route::get('/Delete/V-Room/Order/{encrypted_order_id}',[admin_ctrl::class,'delete_vRoom_order']);
        //delete Inquiry order
        Route::get('/Delete/Inquiry/Order/{encrypted_order_id}',[admin_ctrl::class,'delete_Inquiry_order']);
        //delete Inquiry order
        Route::get('/Delete/Service/Order/{encrypted_order_id}',[admin_ctrl::class,'delete_Service_order']);
        //top/selling/report
        Route::get('/top/selling/report',[admin_ctrl::class,'top_selling_report_page']);
    //===================================================================================================================================
    //new routes
        //shipping_reqest_from
        Route::get('/add/new/shipping/request',[shipping_ctrl::class,'shipping_reqest_from']);
        //add new shipping order function
        Route::post('/add/new/shipping/order',[shipping_ctrl::class,'addNewShippingFunction']);
        //add shippment item 
        Route::get('/add/new/shipping/item/{shipment_id}',[shipping_ctrl::class,'shipping_item_from'])->name('shipment.details');
        //addShippingItemData
        Route::post('/save/data',[shipping_ctrl::class,'addShippingItemData']);
        //shipping_data_list
        Route::get('/shipping/data',[shipping_ctrl::class,'shipping_data_list'])->name('shippingData');
        //shipping_details
        Route::get('/shipping/data/details/{shipment_id}',[shipping_ctrl::class,'shipping_details'])->name('shipmentDetailsData');
        //editeShippingDataForm
        Route::get('/edite/main/shipping/data/{shipment_id}',[shipping_ctrl::class,'editeShippingDataForm'])->name('editeShippingDataForm');
        //editeshippingfinction
        Route::post('/edite/shipping/data',[shipping_ctrl::class,'editeshippingfinction']);
        //editeShippingItemDataForm
        Route::get('/edite/shipping/item/{shipment_item_id}',[shipping_ctrl::class,'editeShippingItemDataForm'])->name('editeShippingItemDataForm');
        //editeshippingitemdata
        Route::post('/edite/shipping/item/data',[shipping_ctrl::class,'editeshippingitemdata']);
        //editeFinancialdata
        Route::post('/edite/financialform/shipping/item/data',[shipping_ctrl::class,'editeFinancialdata']);
        //addPaymentStatus
        Route::post('/add/payment/statu',[shipping_ctrl::class,'addPaymentStatus']);
        //addTrackingStatus
        Route::post('/add/tracking/statu',[shipping_ctrl::class,'addTrackingStatus']);
        //addshippingdocument
        Route::post('/add/shipping/document',[shipping_ctrl::class,'addshippingdocument']);
        //deleteTrackingStatus
        Route::get('/delete/tracking/status/{status_id}',[shipping_ctrl::class,'deleteTrackingStatus']);
         //deletePaymentStatus
         Route::get('/delete/payment/status/{status_id}',[shipping_ctrl::class,'deletePaymentStatus']);
         //deleteing shipping item
         Route::get('/delete/shipping/item/data/{shipping_item_id}',[shipping_ctrl::class,'DeleteShippmentItemData']);
         //delete shipping data
         Route::get('/delete/shipping/data/{shipment_id}',[shipping_ctrl::class,'DeleteShippmentData']);

    //=============================================================================================

});


