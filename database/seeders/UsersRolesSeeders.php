<?php

namespace Database\Seeders;

use App\Models\UsersRolesModel;
use Faker\Core\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File as FacadesFile;

class UsersRolesSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $sRole = 'user_role_seeder' ;

        if (DB::table('seeder_track_list')->where('seeder_name', $sRole)->exists()) {
            return; 
        }

        // $json = File::get(database_path('data/users.json'));
        $sJson = FacadesFile::get(database_path('data/user_roles.json')) ;
        $data = json_decode($sJson);

        foreach ($data as $user) {
             UsersRolesModel::create([
                'type' => $user->name,
            ]);
        }

        
        DB::table('seeder_track_list')->insert([
            'seeder_name' => $sRole,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}