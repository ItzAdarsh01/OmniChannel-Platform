<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintsController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\UserRegistrationMasterController;
use Mews\Captcha\Facades\Captcha;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\CreatedComplaintController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IVRController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CallRecodingController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\SocialMediaComplaintController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\FeederOutageDeailsController;
use App\Http\Controllers\MailTiggerForDevController;


// Route::middleware(['throttle:api'])->group(function () {

// });
// Public routes
Route::post('/register', [AuthController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login'])->name('login');

// Route::post('/login', [AuthController::class, 'login'])->name('api.login');
// if (request()->ip() === '49.50.73.97') {
//     Route::post('/login', [AuthController::class, 'login'])->name('login');
// } else {
//     // for else middleware 
//     Route::post('/login', [AuthController::class, 'login'])
//         ->name('login')
//         ->middleware('throttle:login');
// }

Route::post('/login', [AuthController::class, 'login'])
        ->name('login')
        ->middleware('throttle:login');

Route::post('/forgotpassword',[AuthController::class,'forgotpassword']);
Route::post('/changepassword', [AuthController::class, 'changepassword'])->name('api.changepassword');
    
Route::get('/user', [AuthController::class, 'user']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('users', [UserController::class, 'getAllUsers'])->name('api.users');
Route::get('users/{id}', [UserController::class, 'getUserById']);
Route::post('users/add',[UserController::class,'createuser']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/deleteuser/{id}', [UserController::class, 'deleteUser']);
Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus']);


Route::get('getmodules',[ModuleController::class,'getModules']);

//Consumer registration 
Route::post('/sendotp',[UserRegistrationMasterController::class,'sendotp'])->middleware('throttle:5,1'); // 5 requests per 1 minute
Route::post('/otp_verification',[UserRegistrationMasterController::class,'verifyotpregister']);
Route::post('/loginotp',[UserRegistrationMasterController::class,'loginotp'])->middleware('throttle:5,1');; // 5 requests per 1 minute
Route::post('/loginverify',[UserRegistrationMasterController::class,'loginverify']);
Route::post('/consumer_registration',[UserRegistrationMasterController::class,'register']);
Route::post('/account-deactivate',[UserRegistrationMasterController::class,'accountDeactivate']);
Route::post('/consumer-remove',[UserRegistrationMasterController::class,'removeConsumerNumber']);

Route::get('/get-ho-names', [AreaController::class, 'getHoNames']);
Route::get('/get-co-names', [AreaController::class, 'getCoNames']);
Route::get('/get-co-names/{ho_code}', [AreaController::class, 'getCoNames']);
Route::get('/get-do-names/{co_code}', [AreaController::class, 'getDoNames']);
Route::get('/get-sdo-names/{co_code}/{do_code}', [AreaController::class, 'getSdoNames']);
Route::get('/get-sdo-names/{do_code}', [AreaController::class, 'getSdoNamesForListFilter']);
Route::get('/get-districts/{sdo_code}', [AreaController::class, 'getDistricts']);
Route::get('/get-talukas/{district}', [AreaController::class, 'getTalukas']);
Route::get('/get-areas/{taluka}', [AreaController::class, 'getAreas']);
Route::get('/get-area-details/{area_id}', [AreaController::class,'getAreaDetails']);
Route::post('/update-frtareadetails/{id}', [AreaController::class, 'updateFrtAreaDetail']);

Route::post('/insert-area-details', [AreaController::class, 'insertAreaDetails']);

//complaint api
Route::get('/get-sdo-names-by-area/{area}', [AreaController::class, 'getSdoListByArea']);
Route::resource('comp', ComplaintsController::class);
Route::resource('comphist',ComplaintsController::class);


Route::middleware(['throttle:api'])->group(function () {

    Route::post('/register_complaint_crm',[ComplaintController::class,'complaintRegisterFromCRM'])->name('api.register-complaint');
    Route::post('/register_complaint',[ComplaintController::class,'registerComplaintMobile']);//no login

    Route::post('/login_complaint_register',[ComplaintController::class,'loginComplaintRegister']);

});

Route::post('/assign_complaint',[ComplaintController::class,'assignComplaint']);
Route::post('/reassign_complaint',[ComplaintController::class,'reassignComplaint']);
Route::post('/complaint_resolved',[ComplaintController::class,'ComplaintResolved']);
Route::get('/gettypeof_complaint', [ApiController::class,'getTypeOfComplaint']);
Route::get('/gettypeof_complaint_mobile', [ApiController::class,'getTypeOfComplaintMobile']);
Route::get('/getcomplaint_category', [ApiController::class,'Category']);
Route::get('/getcomplaint_category_mobile', [ApiController::class,'CategoryMobile']);
Route::get('/get_city_details',[ComplaintController::class,'getCityDetails']);
Route::post('/get_consumerno',[ComplaintController::class,'getConsumerNo']);
Route::post('/get_consumerdetails',[ComplaintController::class,'getConsumerDetails']);
Route::post('/get_dgvcluserdetails',[UserController::class,'getDgvclUserDetails']);

Route::post('/get_complaintdetails',[ComplaintController::class,'getdetails']);
Route::post('/get_complaintwebsitemobiledetails',[ComplaintController::class,'getWebsiteMobiledetails']);
Route::post('/get_officersforassign',[ComplaintController::class,'getOfficersForAssign']);

Route::middleware('validuser')->group(function () {
Route::get('/complaint-record/{id}',[ComplaintController::class,'getCompaintDetails']);
});
Route::post('/complaint_by_id',[ApiController::class,'ComplaintById']);
Route::put('/profile/update', [ProfileController::class, 'update']);
Route::put('/change_password',[ProfileController::class, 'changePassword'])->middleware('throttle:password_change');

//Brijesh Sharma
Route::post('/complaint-final-submit',[ComplaintController::class,'complaintFinalSubmit'])->name('complaint-final-submit');
Route::get('/complaint-lastrecords',[ComplaintController::class,'getLastComplaintList'])->name('api.complaint-lastrecords');
Route::get('/complaint-report',[DrilDownReportController::class,'index'])->name('api.complaint-report');
Route::get('/user-report',[DrilDownReportController::class,'userReport'])->name('api.user-report');
Route::post('/complaint-assign-process',[CreatedComplaintController::class,'complaintAssignProcess'])->name('complaint-assign-process');

Route::get('/consumer-ivr/{mobile}',[IVRController::class,'getConsumerBillingData']);
Route::get('/consumer-data/{mobile}',[WebController::class,'getDetailbyMobile']);
Route::post('/consumer-no-delete',[ApiController::class,'deleteMappingConsumerNo'])->name('consumer-no-delete');
Route::get('/send-otp/{mobile}',[ApiController::class,'sendOTP']);
Route::post('/otp-verify',[ApiController::class,'verifyOtp'])->name('otp-verify');
Route::post('/call-recoding/{mobile}',[CallRecodingController::class,'index']);

//Route::get('/consumer_all_details/{id}',[ComplaintController::class,'ConsumerAllDetails']);
// Route::post('/mo_login_complaint_register',[ApiController::class,'loginComplaintRegister']);
///All Route for Mobile App

Route::post('/mo_get_complaintdetails',[ApiController::class,'getCompaintdetailsForAll']);
Route::post('/complaint_status', [ApiController::class, 'getComplaintForUser']);
Route::post('/complaint_resolved_frt',[ComplaintController::class,'CompliantResolvedFRT']);
Route::get('/complaint_priority',[ApiController::class,'ComplaintPriority']);
Route::get('/consumer_details/{id}',[ApiController::class,'getConsumerDetails']);
Route::get('/areaoutage_details/{id}',[ApiController::class,'getAreaOutage']);
Route::post('/mo_complaint_status', [ApiController::class, 'getComplaintForMobileUser']);

//All Route for Web

Route::post('/web_login_complaint_register',[WebController::class,'WebLoginComplaintRegister']);
Route::post('/web_complaint_register',[WebController::class,'WebRegisterComplaint']);
Route::post('/webuser_consumer_no_mapping',[WebController::class,'UserConsumerNoMapping']);
Route::post('/web_singleclickcomplaint',[WebController::class,'SingleClickComplaint']);

//Otp Api for both mobile and web

Route::post('/otp_non_registered_user',[ApiController::class,'otpForNonRegisteredUsers']);
Route::post('/otp_verify_non_registered_user',[ApiController::class,'verifyOtpForNonRegisteredUsers']);
Route::get('/filtercomplaints',[DashboardController::class,'filterComplaints']);

//Social Media 13 May

Route::post('/get_twitter_form_details',[SocialMediaController::class,'getTwitterDetails']);
Route::post('/get_facebook_form_details',[SocialMediaController::class,'getFacebookDetails']);
Route::post('/get_whatsapp_form_details',[SocialMediaController::class,'getWhatsAppDetails']);
Route::post('/get_reply_form_details',[SocialMediaComplaintController::class,'replyFormDetails']);

//16 May
Route::post('/facebook/reply', [FacebookController::class, 'sendReply'])->name('facebook.reply');

//19 May
Route::post('/mobilelogout',[AuthController::class,'mobileLogout']);

//20 June 
Route::get('/feeder-outage-json', [FeederOutageDeailsController::class, 'feederOutageJson']);

 //11 July
Route::post('/send-email-verification', [ProfileController::class, 'sendEmailCode'])->middleware('throttle:code_send');
Route::post('/verify-email-code', [ProfileController::class, 'verifyEmailCode'])->middleware('throttle:code_send');

Route::post('/send-sms-verification', [ProfileController::class, 'sendSmsCode'])->middleware('throttle:code_send');
Route::post('/verify-sms-code', [ProfileController::class, 'verifySmsCode'])->middleware('throttle:code_send');

Route::post('/sm-complaint', [MailTiggerForDevController::class, 'getSmartMeterComplaintRaised']);
Route::post('/sm-complaint-status', [MailTiggerForDevController::class, 'getSmartMeterComplaintStatus']);
Route::post('/smtt', [MailTiggerForDevController::class, 'getSmartMeterData']);