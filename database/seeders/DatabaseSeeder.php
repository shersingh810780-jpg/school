<?php

namespace Database\Seeders;

use App\Models\User;
//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
   // use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
       $superAdminRole = Role::firstOrCreate([
            'name'=> 'School Admin',
        ]);

        $superAdminUser = User::firstOrCreate([
             'name'  => 'School Admin',
             'email' => 'school@codizar.com',
             'password' => bcrypt('school@123'),
        ]);

         if(! $superAdminUser->hasRole('School Admin')){
            $superAdminUser->assignRole($superAdminRole);
         }
         

         // (OPTIONAL) NORMAL ADMIN
         

        $role = Role::firstOrCreate(['name'=>'Admin']);

        $admin = User::factory()->create([
           'name'=>'Admin',
           'email'=>'admin@gmail.com',
           'password'=>bcrypt('cod@32'),
        ]);
        
         $admin->assignRole($role);

    }
}
