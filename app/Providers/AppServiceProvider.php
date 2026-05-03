<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Module;
use App\Models\Userpermission;
use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
//use App\Illuminte\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //  
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
{
    $menus = Module::where('is_submodule', 0)->orderBy('issort')->get();
    View::share('menus', $menus);
     $smtp = SmtpSetting::latest()->first(); 

    if ($smtp && $smtp->mail_host && $smtp->mail_username) {

        Config::set('mail.default', 'smtp');

        Config::set('mail.mailers.smtp.transport', 'smtp');
        Config::set('mail.mailers.smtp.host', $smtp->mail_host);
        Config::set('mail.mailers.smtp.port', $smtp->mail_port);
        Config::set('mail.mailers.smtp.username', $smtp->mail_username);
        Config::set('mail.mailers.smtp.password', $smtp->mail_password);
        Config::set('mail.mailers.smtp.encryption', $smtp->mail_encryption);

        Config::set('mail.from.address', $smtp->mail_from_address);
        Config::set('mail.from.name', $smtp->mail_from_name);
    }

        View::composer('*', function ($view) {
            $facebookCount = DB::table('facebook_comments')
                ->where('status', 'open')
                ->count();

            $whatsappCount = DB::table('whatsapp_complaints')
                ->where('status', 'open')
                ->count();

            $emailCount = DB::table('omnichannel_messages')
                ->where('is_replied', 0)
                ->count();

             $view->with([
                'facebookCount' => $facebookCount,
                'whatsappCount' => $whatsappCount,
                'emailCount' => $emailCount
            ]);

            $view->with([
                'facebookCount' => $facebookCount,
                'whatsappCount' => $whatsappCount,
                'emailCount' => $emailCount
            ]);
        });
    //$auth=Auth::user()->id;
    // $permission= Userpermission::where('user_id',auth()->user()->id)->get();
    // View::share('modulesWithPermission', $modulesWithviewPermission);
}

}
