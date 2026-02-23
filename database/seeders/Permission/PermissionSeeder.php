<?php

namespace Database\Seeders\Permission;

use Illuminate\Database\Seeder;
use App\Models\Permission\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $models = ['user', 'role', 'organization'];
        $actions = ['create', 'read', 'update', 'delete'];

        foreach ($models as $model) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$action}_{$model}"
                ]);
            }
        }
    }
}
