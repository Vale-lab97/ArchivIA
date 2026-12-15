<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //RESET CACHE
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::firstOrCreate(['name'=>'admin', 'guard_name'=>'web']);
        $operatoreRole = Role::firstOrCreate(['name'=>'operatore', 'guard_name'=>'web']);
        $visualizzatoreRole = Role::firstOrCreate(['name'=>'visualizzatore', 'guard_name'=>'web']);

        $admin = User::updateOrcreate(
            ['name' => 'admin'],
            ['email' => 'admin@admin.com',
            'email_verified_at' => now(),
            'password' => bcrypt('12345678'),
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'current_team_id' => null,
            'is_admin' => true
            ]
        );

        $operatore = User::updateOrCreate(
            ['name' => 'operatore'],
            ['email' => 'operatore@operatore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('12345678'),
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'current_team_id' => null,
            'is_admin' => false,
            ]
        );



        $visualizzatore = User::updateOrCreate(
            ['name' => 'visualizzatore'],
            ['email' => 'visualizzatore@visualizzatore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('12345678'),
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'current_team_id' => null,
            'is_admin' => false,
            ]
        );


        //PERMESSI ADMIN
        Permission::findOrCreate('create documenti', 'web');
        Permission::findOrCreate('list documenti', 'web');
        Permission::findOrCreate('view documenti', 'web');
        Permission::findOrCreate('update documenti', 'web');
        Permission::findOrCreate('delete documenti', 'web');

        Permission::findOrCreate('create contribuenti', 'web');
        Permission::findOrCreate('list contribuenti', 'web');
        Permission::findOrCreate('view contribuenti', 'web');
        Permission::findOrCreate('update contribuenti', 'web');
        Permission::findOrCreate('delete contribuenti', 'web');

        Permission::findOrCreate('create fascicoli', 'web');
        Permission::findOrCreate('list fascicoli', 'web');
        Permission::findOrCreate('view fascicoli', 'web');
        Permission::findOrCreate('update fascicoli', 'web');
        Permission::findOrCreate('delete fascicoli', 'web');

        Permission::findOrCreate('create ruoli', 'web');
        Permission::findOrCreate('list ruoli', 'web');
        Permission::findOrCreate('view ruoli', 'web');
        Permission::findOrCreate('update ruoli', 'web');
        Permission::findOrCreate('delete ruoli', 'web');

        Permission::findOrCreate('create permessi', 'web');
        Permission::findOrCreate('list permessi', 'web');
        Permission::findOrCreate('view permessi', 'web');
        Permission::findOrCreate('update permessi', 'web');
        Permission::findOrCreate('delete permessi', 'web');

        Permission::findOrCreate('create user', 'web');
        Permission::findOrCreate('list user', 'web');
        Permission::findOrCreate('view user', 'web');
        Permission::findOrCreate('update user', 'web');
        Permission::findOrCreate('delete user', 'web');

        $currentPermissions = Permission::all();
        $adminRole->givePermissionTo($currentPermissions);
        $admin->assignRole($adminRole);


        //PERMESSI OPERATORE
        Permission::findOrCreate('create documenti', 'web');
        Permission::findOrCreate('list documenti', 'web');
        Permission::findOrCreate('view documenti', 'web');
        Permission::findOrCreate('update documenti', 'web');

        Permission::findOrCreate('create contribuenti', 'web');
        Permission::findOrCreate('list contribuenti', 'web');
        Permission::findOrCreate('view contribuenti', 'web');
        Permission::findOrCreate('update contribuenti', 'web');

        Permission::findOrCreate('create fascicoli', 'web');
        Permission::findOrCreate('list fascicoli', 'web');
        Permission::findOrCreate('view fascicoli', 'web');
        Permission::findOrCreate('update fascicoli', 'web');

        $operatorePermission=(['create documenti', 'list documenti', 'view documenti', 'update documenti',
        'create contribuenti','list contribuenti','view contribuenti','update contribuenti',
        'create fascicoli','list fascicoli','view fascicoli','update fascicoli']);
        $operatoreRole->givePermissionTo($operatorePermission);
        $operatore->assignRole($operatoreRole);


        //PERMESSI VISUALIZZATORE

        Permission::findOrCreate('list documenti', 'web');
        Permission::findOrCreate('view documenti', 'web');

        Permission::findOrCreate('list contribuenti', 'web');
        Permission::findOrCreate('view contribuenti', 'web');

        Permission::findOrCreate('list fascicoli', 'web');
        Permission::findOrCreate('view fascicoli', 'web');

        Permission::findOrCreate('list ruoli', 'web');
        Permission::findOrCreate('view ruoli', 'web');

        Permission::findOrCreate('list permessi', 'web');
        Permission::findOrCreate('view permessi', 'web');

        $visualizzatorePermission = (['list documenti', 'view documenti', 'list contribuenti', 'view contribuenti',
        'list fascicoli', 'view fascicoli' , 'list ruoli' , 'view ruoli' , 'list permessi', 'view permessi',]);
        $visualizzatoreRole->givePermissionTo($visualizzatorePermission);
        $visualizzatore->assignRole($visualizzatoreRole);

        
    }
}
