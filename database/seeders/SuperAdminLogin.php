<?php

namespace Database\Seeders;

use App\Helpers\ErrorLogger;
use App\Models\AuthenticationCustModel;
use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminLogin extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{

            $sRole = 'super_admin_details' ;

            if (DB::table('seeder_track_list')->where('seeder_name', $sRole)->exists()) {
                return; 
            }
    

            $sCust = new AuthenticationCustModel() ;
            $sCust->cust_first_name = 'Super' ;
            $sCust->cust_last_name = 'Admin' ;
            $sCust->cust_email_id = 'kislay.raj.maventechie@gmail.com' ;
            $sCust->cust_phone_no  = '9898989898' ;
            $sCust->cust_password =  Hash::make('Fuud@2024') ;
            $sCust->cust_bio = 'Super A)dmin' ;
            $sCust->cust_state = NULL ;
            $sCust->cust_country = NULL ;
            $sCust->cust_postal = NULL ;
            $sCust->type = '1' ;
            $sCust->deleted = 0 ;
            $sCust->added_on = now() ;

            $sCust->save() ;

            DB::table('seeder_track_list')->insert([
                'seeder_name' => $sRole,
                'created_at' => now(),
                'updated_at' => now(),
            ]);


        }catch(Exception $e){
            session(['errorRegistraion' => config('workflow.E2') ]) ;
            ErrorLogger::logError($e->getMessage());

        }

    }
}
