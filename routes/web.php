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
use App\Http\Controllers\GpsTrackingController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\SmartMeterComplaintController;
use App\Http\Controllers\OmniChannelController;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\JitsiController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\RosterController;
use Illuminate\Routing\Redirector\URL;


// Route::get('/test-mail', function () {
//     try {
//         Mail::raw('Test mail working', function ($message) {
//             $message->to('kas0adarsh404@gmail.com')
//                     ->subject('SMTP Test');
//         });

//         return "Mail sent successfully";
//     } catch (\Exception $e) {
//         return $e->getMessage();
//     }
// });
Route::get('/logs11', function () {
    Log::channel('custom_test_log')->info('Custom test route hit.');
    return "Custom log created successfully!";
});
Route::get('/chatwoot-auto-login', [OmniChannelController::class, 'chatwootAutoLogin']);
Route::get('/chatwoot-sso', [OmniChannelController::class, 'getChatwootSSOLink']);

Route::get('/feedback/{complaint_no}',[ComplaintController::class, 'feedbackShowByLink'])->name('feedback.show')->middleware('signed');
Route::post('/feedback/{complaint_no}',[ComplaintController::class, 'feedbackSubmitByLink'])->middleware('signed');

Route::view('/dashboard/dialer', 'dialer.dialer');

Route::post('/smtt', [MailTiggerForDevController::class, 'getSmartMeterData']);
Route::get('/api11', [MailTiggerForDevController::class, 'index']);
// Route::get('/complaint-register-by-consumer', [ComplaintController::class, 'complaintRegisterByConsumerView2']);

Route::get('/complaint-register-by-consumer/{conversation_id}', [ComplaintController::class, 'complaintRegisterByConsumerView'])
    ->name('complaint.register')
    ->middleware('signed');
Route::post('/api-test', [MailTiggerForDevController::class, 'apiTest'])->name('api-test-1');
Route::get('/smart-meter-details',[MailTiggerForDevController::class,'smartMeterDetailsProd']);

Route::get('/clear-sessions/{key?}', [DeviceController::class, 'clear'])->middleware('throttle:clear-sessions-limit')->name('clear.sessions');


// Route::post('/api/store-ip', [MailTiggerForDevController::class, 'storeIp']);
// Route::get('/proxy-audio/{filename}', function ($filename) {
//     $remoteUrl = 'http://10.0.64.250/RECORDINGS/MP3/' . $filename;
//     $client = new \GuzzleHttp\Client();
//     $response = $client->get($remoteUrl);
//     return response($response->getBody(), 200)
//         ->header('Content-Type', 'audio/mpeg');
// });
Route::get('/proxy-audio/{filename}', function ($filename) {

    $remoteUrl = 'http://49.50.73.170/RECORDINGS/MP3/' . $filename;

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
    Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 
    Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
    Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset-password');
    // Route::get('/change-password', function (\Illuminate\Http\Request $request) {
    //     $mobile_number = $request->cookie('mobile_number'); // Get mobile number from cookie
    //     return view('change-password', compact('mobile_number'));
    // })->name('change-password');

Route::middleware(['validuser','prevent-back-history','logs'])->group(function(){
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

    Route::get('/dashboard/omnichannel/complaintregister',[OmniChannelController::class,'complaintRegisterByOmniChannel'])->name('complaintregister-by-omnichannel');

    Route::get('/dashboard/complaintregister/{id}',[ComplaintController::class,'index']);

    Route::get('/dashboard/complaintdetails',[ComplaintController::class,'complaintdetails']);

    Route::post('/dashboard/complaintdetails',[ComplaintController::class,'complaintdetails'])->name('searchpost');

    Route::get('/dashboard/consumerlist',[ComplaintController::class,'vip_noto_consumers'])->name('vip_noto_consumers');
    //route for excel upload and download
    Route::get('/vip-consumers/download-format', [ComplaintController::class, 'downloadFormat'])->name('vip.download');
    Route::post('/vip-consumers/upload', [ComplaintController::class, 'uploadExcel'])->name('vip.upload');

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
    Route::get('/dashboard/csatreport', [OmniChannelController::class, 'csatReport'])->name('csatreport');
    Route::get('/csat/export', [OmniChannelController::class, 'exportCsatExcel'])->name('csat.export');
    Route::get('dashboard/ahtreport', [OmniChannelController::class, 'ahtReport'])->name('ahtreport');
    Route::get('/aht/export', [OmniChannelController::class, 'exportAhtExcel'])->name('aht.export');
    Route::get('/dashboard/callsansweredabandonedreport', [OmniChannelController::class, 'callsAnsweredAbandonedReport'])->name('callsansweredabandonedreport');
    Route::get('/caar/export', [OmniChannelController::class, 'exportCaarExcel'])->name('caar.export');
    // Route::get('/aht-export', [OmniChannelController::class, 'callsAnsweredAbandonedReportExport'])->name('caar.export');
    Route::get('/dashboard/formbuilder',[OmniChannelController::class,'formBuilder'])->name('formbuilder');
    // Route::get('/dashboard/facebookcomplaints',[OmniChannelController::class,'facebookCompaint'])->name('facebookcomplaints');
    Route::get('/dashboard/socialmediacomplaint',[OmniChannelController::class,'socialMediaComplaint'])->name('socialmediacomplaint');
    Route::get('/dashboard/configuresocialmedia',[OmniChannelController::class,'configureSocialMedia'])->name('configuresocialmedia');
    Route::post('/save-social', [OmniChannelController::class, 'saveSocialMediaCredentials'])->name('save.social');
    Route::get('/dashboard/campaignlist',[OmniChannelController::class,'campaignList'])->name('campaignlist');

    //Roster Routes
    Route::get('/dashboard/attendanceroster', [RosterController::class, 'index'])->name('roster.attendanceroster');
    // Agent Master
    Route::get('/agents', [RosterController::class, 'getAgents']);
    Route::post('/agent/save', [RosterController::class, 'saveAgent']);

    // Process
    Route::get('/processes', [RosterController::class, 'getProcesses']);

    // Add to roster
    Route::post('/add-single', [RosterController::class, 'addSingle']);
    Route::post('/add-bulk', [RosterController::class, 'addBulk']);

    // Roster view
    Route::get('/list', [RosterController::class, 'getRoster']);

    // Update cell
    Route::post('/update-cell', [RosterController::class, 'updateCell']);

    //Forecasting

    Route::get('/dashboard/forecasting', [RosterController::class, 'forecasting'])->name('forecasting');
    Route::post('/forecast/store', [RosterController::class, 'store']);

    //Roster Routes

    // Facebook Integration Routes
    Route::get('/facebook/sync-posts', [FacebookController::class, 'syncPosts']);
    Route::get('/facebook/sync-comments/{postId}', [FacebookController::class, 'syncComments']);
    Route::get('/dashboard/facebookcomplaints', [FacebookController::class, 'getPosts'])->name('facebookcomplaints');
    Route::get('/facebook/comments/{postId}', [FacebookController::class, 'getComments']);
    Route::post('/facebook/reply', [FacebookController::class, 'replyComment']);

    //Softphone route
    Route::get('/dashboard/softphone', function () {
        return view('softphone');
    })->name('softphone');
    Route::get('/dashboard/configuresla', [OmniChannelController::class, 'slaMaster'])->name('sla.master');
    Route::post('/save-sla', [OmniChannelController::class, 'saveSla'])->name('save.sla');
    Route::post('/delete-sla', [OmniChannelController::class, 'deleteSla']);
    //
    Route::get('/dashboard/website-mobilecomplaints',[ComplaintController::class,'getWebsiteAndMobileCompaintList'])->name('website-mobilecomplaints');
    Route::get('/dashboard/followuplist',[ComplaintController::class,'getCompaintList'])->name('followuplist');
    Route::get('/dashboard/closedcomplaintlist',[ComplaintController::class,'getClosedCompaintList'])->name('closedcomplaintlist');
    Route::post('/save-qa-score', [ComplaintController::class, 'saveQaScore']);
    Route::post('/save-qa-score-sa', [OmniChannelController::class, 'saveQaScoreForSentimentAnalysis']);
    Route::get('/get-score/{recording_id}', [OmniChannelController::class, 'getManualQAScoreForSentimentAnalysis']);
    Route::get('/get-ai-score/{recording_id}', [OmniChannelController::class, 'getAIScore']);
    Route::get('/dashboard/sentimentanalysis', [OmniChannelController::class, 'SentimentAnalysis'])->name('sentimentanalysis');
    Route::get('/sentimentanalysis/export', [OmniChannelController::class, 'SentimentAnalysisExportExcel'])->name('sentimentanalysis.export');
    Route::get('/call-recordings/{mobile}', [CallRecodingController::class, 'index'])->name('call.recordings');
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

    // 26 Sept
    Route::get('/export-closedcomplaint', [ReportController::class, 'closedComplaintReport'])->name('closedcomplaint.export');
    Route::get('/export-customerfeedback', [ReportController::class, 'customerFeedbackReport'])->name('followuplist.export');
    // 26 Sept

    // Category & Sub Category & Type of complaint
    Route::match(['get', 'post'], '/dashboard/category-manage', [CategorySubCategoryController::class, 'indexCategory']);
    Route::match(['get', 'post'], '/dashboard/subcategory-manage', [CategorySubCategoryController::class, 'indexSubCategory']);
    Route::match(['get', 'post'], '/dashboard/typeofcomplaint-manage', [CategorySubCategoryController::class, 'indexTypeOfComplaint']);
    
    Route::get('/gpstracking',[GpsTrackingController::class,'index'])->name('gpstracking');
    Route::get('/gpstgracking',[GpsTrackingController::class,'getVehicleLocation'])->name('gps.search');
     
    //7-8 July by Adarsh
    Route::get('/dashboard/dgvcl-api-logs',[AuditController::class,'dgvclApiLogs'])->name('dgvcl-api-logs');
    Route::get('/export-tatreport', [ReportController::class, 'exportTatReport'])->name('tatreport.export');

    //15 jan
    Route::post('/update-callback-status', [ComplaintController::class, 'updateCallback'])->name('update.callback.status');
    // The Menu Link
    Route::get('/dashboard/createmeetlink', function () {
        return redirect('meet');
    });

    // The Meeting Page (Agent & Customer both land here)
    Route::get('/meeting/{roomId}', [JitsiController::class, 'joinSession'])->name('jitsi.join');

    // Status Update
    Route::patch('/video/session/{id}/status', [JitsiController::class, 'updateStatus']);
    Route::get('/dashboard/omnichannel',[OmniChannelController::class,'chatwootIntegartion']);
    Route::get('/dashboard/cobrowse',[OmniChannelController::class,'cobrowserIntegartion']);
    Route::post('/tag-complaint', [CreatedComplaintController::class, 'tagComplaint']);

    Route::get('/dashboard/whatsapp/',[OmniChannelController::class,'whatsappMessageList'])->name('whatsappcomplaintlist');
    Route::post('/update-whatsappcomplaint-status', [OmniChannelController::class, 'updateWhatsappComplaintStatus'])->name('update.whatsappcomplaint.status');
    Route::get('/email/reply/{id}', [OmniChannelController::class, 'EmailReplyForm']);
    Route::post('/email/send-reply', [OmniChannelController::class, 'RegisterEmailComplaintAndSendReply']);
    Route::get('/dashboard/sentimentanalysis', [OmniChannelController::class, 'SentimentAnalysis'])->name('sentimentanalysis');
    Route::get('/dashboard/configuresmtp', [OmniChannelController::class, 'configureSmtp'])->name('configure.smtp');
    Route::post('/dashboard/configuresmtp/save', [OmniChannelController::class, 'saveSmtp'])->name('save.smtp');
    Route::get('/dashboard/configureimap', [OmniChannelController::class, 'configureImap'])->name('configure.imap');
    Route::post('/dashboard/configureimap/save', [OmniChannelController::class, 'saveImap'])->name('save.imap');
});

Route::get('/allfeederoutage',[FeederOutageDeailsController::class,'feederOutageDetails']);
Route::get('/get-vehicle-by-user',[GpsTrackingController::class,'getVehicleByUser'])->name('gps.get-vehicle-by-user');
// Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');
//23 July
Route::post('/followupsdo/store', [ComplaintController::class, 'followUpSDO'])->name('followupSDO.store');
//30-07-2025
Route::get('follow_up_list_export',[ReportController::class, 'exportFollowUpList'])->name('export.followuplist');
// Route::get('/logout',[AdminController::class,'logout'])->name('logout');

// 23 Sept
Route::get('dashboard/snmp', [DeviceController::class, 'index'])->name('devices.index');

//1 Oct
Route::get('dashboard/smartmetercomplaintlist',[SmartMeterComplaintController::class,'index'])->name('smartmetercomplaintlist');

//6 Oct
Route::get('/devices/export-snmp-report', [DeviceController::class, 'snmpReport'])->name('devices.exportsnmpreport');
Route::get('/dashboard/frtdashboard',[DashboardController::class,'frtDashboard'])->name('frt.dashboard');
Route::get('/dashboard/frt-dashboard-report',[ReportController::class,'frtDashboardReport'])->name('export.frtdashboard');

Route::get('/dashboard/email',[OmniChannelController::class,'emailmessage'])->name('emailmessage');
Route::get('/dashboard/ivrdata',[OmniChannelController::class,'ivrData'])->name('ivrdata');


// 14 Oct
// Route::get('/health-check', function () {
//     try {
//         // Minimal DB check to ensure code and DB are working
//         DB::select('SELECT 1');
//         return response()->json(['status' => 'ok'], 200);
//     } catch (\Exception $e) {
//         return response()->json(['status' => 'db_error', 'message' => $e->getMessage()], 500);
//     }
// });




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

