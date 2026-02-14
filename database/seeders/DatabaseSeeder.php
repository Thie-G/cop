<?php

namespace Database\Seeders;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();
         $admin=User::create([
            'name'=>'Admin',
            'email'=>'brightgoliath@gmail.com',
            'password'=>bcrypt('bright21'),

        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]); 

        //create roles

        $adminRole = Role::create(['name' => 'admin']);
        $managerRole = Role::create(['name' => 'user']);

        //create permissions

        $permissions =[
            'create-crop',
            'edit-crop',
            'delete-crop',
            'view-crop',

            'add-user',
            'edit-user',
            'delete user',

            'create-post',
            'edit-post',
            'approve-post',
            'delete-post',
            'view-post',

            'create-report',
            'view-report',

        ]; 

        foreach($permissions as $permission){

            Permission::create(['name' => $permission]);
        }

        //Assign all permissions to admin

        $adminRole->syncPermissions($permissions);

        //assign limited permissions to user

         $managerRole->syncPermissions                  
         ([
            'create-post',                                         
            'edit-post',
            'view-post',                                        
            'view-report',
         ]);

         //Assign default user role

         $user = User::create([

            'name'=>'Admin',
            'email'=>'brightgoliath@gmail.com',
            'password'=>bcrypt('bright21'),

         ]);
         
         $user->assignRole('admin');
    }

}
