<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\UserExtended;
use App\Models\Userpermission;

class CreateDgvclUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-dgvcl-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sdoRecords = DB::table('location_master')
            ->select('ho_code','co_code', 'do_code', 'sdo_code')
            ->distinct()
            ->get();

        $bar = $this->output->createProgressBar(count($sdoRecords));
        $bar->start();

        foreach ($sdoRecords as $record) {
            $co = str_pad($record->co_code, 2, '0', STR_PAD_LEFT);
            $do = str_pad($record->do_code, 2, '0', STR_PAD_LEFT);
            $sdo = str_pad($record->sdo_code, 3, '0', STR_PAD_LEFT);

            $baseCode = $co . $do . $sdo;

            $userTypes = [
                'billing' => 9,
                'technical' => 10,
                'frt' => 11,
                'fault' => 8,
            ];
            foreach ($userTypes as $type => $roleId) {

                $username = $baseCode . '_' . $type;
                $plainPassword = Str::random(6);
                $password = 'dgvcl123';

                $user = User::create([
                    'name' => $username,
                    'open_password' =>'dgvcl123',
                    'password' => Hash::make($password),
                    'role_id' => $roleId
                ]);

                UserExtended::create([
                    'user_id' => $user->id,
                    'type' => $user->role_id,
                    'ho_code' => $record->ho_code,
                    'co_code' => $record->co_code,
                    'do_code' =>$record->do_code ,
                    'sdo_code' =>$record->sdo_code,
                ]);

                if($type == 'fault')
                {
                    $moduleIds = [29, 55, 57];
                }
                else
                {
                    $moduleIds = [29, 57];
                }
                   // Insert permissions for each module
                    foreach ($moduleIds as $moduleId) {
                        UserPermission::create([
                            'user_id' => $user->id,
                            'module_id' => $moduleId,
                            'add' => 1,
                            'view' => 1,
                            'edit' => 1,
                            'delete' => 1
                        ]);
                    }

            }

            $bar->advance();
        }

        $bar->finish();
        $this->info("\nAll users created successfully!");
    }
}
