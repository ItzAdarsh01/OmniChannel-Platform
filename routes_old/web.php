<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Models\Module;
use App\Models\Faq;
use App\Models\Announcement;
use App\Http\Middleware\ValidUser;
use Mews\Captcha\Facades\Captcha;
use App\Http\Controllers\MailTiggerForDevController;
use App\Http\Controllers\CreatedComplaintController;
use App\Http\Controllers\AllComplaintBinController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\MISDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\FeederOutageDeailsController;
use App\Http\Controllers\LastLoginInfoController;
use App\Http\Controllers\CategorySubCategoryController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\SocialMediaComplaintController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\GpsTrackingController;
use App\Http\Controllers\CategoryChangeForComplaintController;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\SLAReportController;
use App\Http\Controllers\DeviceController;


Route::get('/send-test-mail', function () {
    try {
        // dd("hii");
        Mail::to('kas0adarsh404@gmail.com')->send(new TestMail());
        return ' Test mail sent successfully!';
    } catch (\Exception $e) {
        return ' Failed to send mail: ' . $e->getMessage();
    }
});

Route::get('/smtt', [MailTiggerForDevController::class, 'getSmartMeterData']);
Route::get('/api', [MailTiggerForDevController::class, 'index']);
Route::post('/api-test', [MailTiggerForDevController::class, 'apiTest'])->name('api-test');
Route::get('/test-sms', [MailTiggerForDevController::class, 'getdgvcl']);
Route::get('/smart_meter_test',[MailTiggerForDevController::class, 'SmartMeterGetComplainFromConsumerNo']);
Route::match(['get', 'post'], '/smart-meter-status', [MailTiggerForDevController::class, 'getSmartMeterStatus']);
Route::get('/smart-meter-status', [MailTiggerForDevController::class, 'getSmartMeterStatus']);
Route::post('/sm-complaint', [MailTiggerForDevController::class, 'getSmartMeterComplaintRaised'])->name('sm-complaint');

Route::get('/proxy-audio/{filename}', function ($filename) {
    $remoteUrl = 'http://10.0.64.250/RECORDINGS/MP3/' . $filename;
    $client = new \GuzzleHttp\Client();
    $response = $client->get($remoteUrl);
    return response($response->getBody(), 200)
        ->header('Content-Type', 'audio/mpeg');
});
//Artisan::call('cache:clear');
Artisan::call('view:clear');
Artisan::call('route:clear');
Artisan::call('config:clear');

Route::get('/',function(){
        $question1 = rand(1,10);
        $question2 = rand(10,20);
        $captchaAnswer = $question1 + $question2;
        session()->put('captchaAnswer', $captchaAnswer);
        return view('login', ["question1"=>$question1, "question2"=>$question2, "captchaAnswer"=>$captchaAnswer]);
    })->name('login');

    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('change-password');

    Route::get('/refresh_captcha', [ForgotPasswordController::class, 'refreshCaptcha'])->name('refresh_captcha');
    Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forgetPassword');
    Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post')->middleware('throttle:api'); 
    Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
    Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset-password');
    // Route::get('/change-password', function (\Illuminate\Http\Request $request) {
    //     $mobile_number = $request->cookie('mobile_number'); // Get mobile number from cookie
    //     return view('change-password', compact('mobile_number'));
    // })->name('change-password');

Route::middleware(['validuser','prevent-back-history','logs','check.password.change'])->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
   // Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');
    Route::get('dashboard/dashboard-old',[AdminController::class,'dashboard'])->name('dashboard-old');
    Route::get('dashboard/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'gu'])) {
            Session::put('locale', $locale);
            App::setLocale($locale);
            // dd(Session::get('locale'), App::getLocale());
        }
        return redirect()->back();
    });
    Route::get('/change-password', [ChangePasswordController::class, 'showChangeForm'])->name('change-password.form');
    Route::post('/change-password', [ChangePasswordController::class, 'change'])->name('change-password.update');
    
    Route::get('/dashboard/addmodules', [ModuleController::class, 'modules']);
    Route::post('/dashboard/addmodules', [ModuleController::class, 'store']);
    Route::get('/dashboard/viewmodules', [ModuleController::class, 'index']);
    Route::get('/dashboard/module/edit/{id}', [ModuleController::class, 'edit'])->name('module.edit');
    Route::put('/dashboard/module/update/{id}', [ModuleController::class, 'update'])->name('module.update');
    Route::delete('/dashboard/module/delete/{id}', [ModuleController::class, 'destroy'])->name('module.destroy');

    Route::resource('/dashboard/faqs', FaqController::class);
    Route::resource('/dashboard/announcements', AnnouncementController::class);
    //Route::get('/dashboard/new-dashboard', [DashboardController::class, 'index'])->name('new-dashboard');
    Route::get('/dashboard/role',[RoleController::class,'list'])->name('dashboard.role');
    Route::get('/dashboard/role/add',[RoleController::class,'add']);
    Route::post('/dashboard/role/add',[RoleController::class,'insert']);
    Route::get('/dashboard/role/edit/{id}',[RoleController::class,'edit'])->name('role.edit');
    Route::put('/dashboard/role/edit/{id}',[RoleController::class,'update'])->name('role.update');
    Route::get('/dashboard/role/delete/{id}',[RoleController::class,'delete'])->name('role.destroy');

    Route::get('/dashboard/users',[Usercontroller::class,'index'])->name('dashboard.users');
    Route::get('/dashboard/users/add',[Usercontroller::class,'create'])->name('user.add');
    Route::get('/dashboard/users/edit/{id}',[UserController::class,'edit'])->name('user.edit');
    Route::get('/change_password',[ProfileController::class,'changePasswordBlade'])->name('changepassword');

    Route::get('/dashboard/managedgvclusers',[UserController::class,'ManageDgvclUsers']);
    Route::get('/dashboard/managedgvclusers/add',[UserController::class,'CreateDgvclUser'])->name('user.createdgvclusers');
    Route::get('/dashboard/users/permissions/{id}',[ModuleController::class,'getModules'])->name('user.permissions');

    Route::post('/dashboard/users/permissions/{id}', [ModuleController::class, 'storePermissions']);

    Route::get('/dashboard/updatearea',[AreaController::class,'areaupdate']);

    Route::get('/dashboard/addarea',[AreaController::class,'addarea']);

    Route::get('/dashboard/complaintregister',[ComplaintController::class,'index'])->name('complaintregister-filter');

    Route::get('/dashboard/complaintregister/{id}',[ComplaintController::class,'index']);

    Route::get('/dashboard/complaintdetails',[ComplaintController::class,'complaintdetails']);

    Route::post('/dashboard/complaintdetails',[ComplaintController::class,'complaintdetails'])->name('searchpost');

    Route::get('/dashboard/consumerlist',[ComplaintController::class,'vip_noto_consumers']);
    Route::get('/dashboard/userwisereport',[ReportController::class,'userwisereport'])->name('userwisereport');

    Route::get('/dashboard/emailandsmslogs',[AuditController::class,'emailsmslogs'])->name('emailandsmslogs');
    Route::get('/dashboard/crmlogs',[AuditController::class,'crmLogsAjax'])->name('crmlogs');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('complaints/report/export', [ReportController::class, 'exportreport'])->name('complaints.report.export');
    Route::get('/complaints-by-rating/{rating}', [RatingController::class, 'getByRating'])->name('complaints.by.rating');

    Route::get('/dashboard_complaint_list',[DashboardController::class,'ComplaintListByStatusRating'])->name('dashboard.complaintlist');
    Route::get('/complaints-by-rating', [DashboardController::class, 'ComplaintListByStatusRating'])->name('complaints.by.rating');
    Route::get('/dashboard/frtreport',[ReportController::class,'frtReportBlade'])->name('frtreportblade');
    Route::get('/dashboard/frtreport/export', [ReportController::class, 'exportFrtReport'])->name('frtreport.export');
    Route::get('/dashboard/crm_logs/export', [AuditController::class,'exportCrmLogs'])->name('crm_logs.export');
    
    //
    // Brijesh Sharma
    Route::get('/dashboard/website-mobilecomplaints',[ComplaintController::class,'getWebsiteAndMobileCompaintList'])->name('website-mobilecomplaints');
    Route::get('/dashboard/followuplist',[ComplaintController::class,'getCompaintList'])->name('followuplist');
    Route::get('/dashboard/closedcomplaintlist',[ComplaintController::class,'getClosedCompaintList'])->name('closedcomplaintlist');
    Route::get('/dashboard/customerfeedbacklist',[ComplaintController::class,'getCustomerFeedbackList'])->name('customerfeedbacklist');
    Route::get('/dashboard/complainttatreport',[ComplaintController::class,'getComplaintTATReportList'])->name('complainttatreport');
    Route::get('/dashboard/complaintreport',[DrilDownReportController::class,'index'])->name('complaintreport');
    Route::get('/dashboard/usersreports',[DrilDownReportController::class,'userReport'])->name('usersreports');
    Route::get('/dashboard/newcomplaintlist',[CreatedComplaintController::class,'index'])->name('newcomplaintlist');
    Route::get('/dashboard/allcomplaintbin',[AllComplaintBinController::class,'index'])->name('allcomplaintbin');
    Route::get('/dashboard/category-sdo',[AdminController::class,'getTotalCategoryWiseSDOTotal'])->name('category-sdo');
    Route::get('/dashboard/last-login', [LastLoginInfoController::class, 'index'])->name('last-login');

    Route::get('/dashboard/allcomplaint', [AllComplaintBinController::class, 'allComplaintList'])->name('allcomplaint');
    Route::get('/dashboard/showgraph', [ChartController::class, 'showGraph'])->name('showgraph');
    Route::get('/dashboard/mis-dashboard', [MISDashboardController::class, 'index'])->name('mis-dashboard');
    Route::get('/export-complaints', [ReportController::class, 'exportComplain'])->name('complaints.export');
    Route::get('/export-user', [LastLoginInfoController::class, 'exportUser'])->name('export.user');

    //29 July
    Route::get('follow_up_list_export',[ReportController::class, 'exportFollowUpList'])->name('export.followuplist');
    // 

    //30 July
    Route::get('/dashboard/slareport', [SLAReportController::class,'index'])->name('slareport.index');
    Route::get('/sla-report-data', [SLAReportController::class, 'getSLAReportData']);
    // 
    // Category & Sub Category & Type of complaint
    Route::match(['get', 'post'], '/dashboard/category-manage', [CategorySubCategoryController::class, 'indexCategory']);
    Route::match(['get', 'post'], '/dashboard/subcategory-manage', [CategorySubCategoryController::class, 'indexSubCategory']);
    Route::match(['get', 'post'], '/dashboard/typeofcomplaint-manage', [CategorySubCategoryController::class, 'indexTypeOfComplaint']);

    //10 June
    Route::get('/dashboard/changecategory', [CategoryChangeForComplaintController::class, 'index']);
    Route::post('/dashboard/changecategory',[CategoryChangeForComplaintController::class,'updateCategory']);

    //7-8 July
    Route::get('/dashboard/dgvcl-api-logs',[AuditController::class,'dgvclApiLogs'])->name('dgvcl-api-logs');
    Route::get('/export-tatreport', [ReportController::class, 'exportTatReport'])->name('tatreport.export');

    //11 July
    // Route::get('/enter-email', [ChangePasswordController::class, 'showEnterEmailForm'])->name('enter-email.form');
    // Route::post('/email/send-code', [ChangePasswordController::class, 'sendCodeForEnterEmail'])->name('email.sendCodeForEnterEmail');
    // Route::get('/email/verify-code', [ChangePasswordController::class, 'verifyCodeForEnterEmailForm'])->name('email.verifyCodeForEnterEmailForm');
    // Route::post('/email/verify-code', [ChangePasswordController::class, 'verifyCodeForEnterEmail'])->name('email.verifyCodeForEnterEmail');
     
});

Route::get('/allfeederoutage',[FeederOutageDeailsController::class,'feederOutageDetails']);

//Social Media 13 May

Route::get('/dashboard/socialmedialinks',[SocialMediaController::class,'index'])->name('socailmedialinks');

Route::get('/dashboard/socialmediacomplaints',[SocialMediaComplaintController::class,'index'])->name('socialmediacomplaints');

//16 May
Route::get('/facebook/webhook', [FacebookController::class, 'verifyWebhook']);
Route::post('/facebook/webhook', [FacebookController::class, 'receiveMessage']);
Route::get('/dashboard/facebook', [FacebookController::class, 'listMessages'])->name('omni_channel.facebook');

//27 May
Route::get('/gpstracking',[GpsTrackingController::class,'index'])->name('gpstracking');
Route::get('/gpstgracking',[GpsTrackingController::class,'getVehicleLocation'])->name('gps.search');
//28 May
Route::get('/get-vehicle-by-user',[GpsTrackingController::class,'getVehicleByUser'])->name('gps.get-vehicle-by-user');

//23 July
Route::post('/followupsdo/store', [ComplaintController::class, 'followUpSDO'])->name('followupSDO.store');
// Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');

// 13 August
Route::get('/export-slareport', [SLAReportController::class, 'exportSlaReport'])->name('slareport.export');

// Route::get('/logout',[AdminController::class,'logout'])->name('logout');

// 23 Sept

Route::get('dashboard/snmp', [DeviceController::class, 'index'])->name('devices.index');





// Route::get('/dashboard/addmodules', [ModuleController::class, 'modules']);
// Route::post('/dashboard/addmodules', [ModuleController::class, 'store']);
// Route::get('/dashboard/viewmodules', [ModuleController::class, 'index']);
// Route::get('/dashboard/module/edit/{id}', [ModuleController::class, 'edit'])->name('module.edit');
// Route::put('/dashboard/module/update/{id}', [ModuleController::class, 'update'])->name('module.update');
// Route::delete('/dashboard/module/delete/{id}', [ModuleController::class, 'destroy'])->name('module.destroy');

// Route::resource('/dashboard/faqs', FaqController::class);
// Route::resource('/dashboard/announcements', AnnouncementController::class);

// Route::get('/dashboard/role',[RoleController::class,'list'])->name('dashboard.role');
// Route::get('/dashboard/role/add',[RoleController::class,'add']);
// Route::post('/dashboard/role/add',[RoleController::class,'insert']);
// Route::get('/dashboard/role/edit/{id}',[RoleController::class,'edit'])->name('role.edit');
// Route::put('/dashboard/role/edit/{id}',[RoleController::class,'update'])->name('role.update');
// Route::get('/dashboard/role/delete/{id}',[RoleController::class,'delete'])->name('role.destroy');

// Route::get('/dashboard/users',[Usercontroller::class,'index'])->name('dashboard.users');
// Route::get('/dashboard/users/add',[Usercontroller::class,'create'])->name('user.add');
// Route::get('/dashboard/users/edit/{id}',[UserController::class,'edit'])->name('user.edit');
// Route::get('/dashboard/users/permissions/{id}',[ModuleController::class,'getModules'])->name('user.permissions');

// Route::post('/dashboard/users/permissions/{id}', [ModuleController::class, 'storePermissions']);

// Route::get('/dashboard/updatearea',[AreaController::class,'areaupdate']);

// Route::get('/dashboard/addarea',[AreaController::class,'addarea']);

// Route::get('/dashboard/complaintregister',[ComplaintController::class,'index']);

// Route::get('/dashboard/complaintregister/{id}',[ComplaintController::class,'index']);


// Route::get('/check-session', function () {
//     return session()->all();
// });
// Route::get('/', function () {
//         return view('welcome');
// })->name('home')->middleware(ValidUser::class);

//Route::get('/login',[AdminController::class,'login'])->name('login');

// Route::post('/loginmatch',[AdminController::class,'loginmatch'])->name('loginmatch');

