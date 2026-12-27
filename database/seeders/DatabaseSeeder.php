<?php
namespace Database\Seeders;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(CatalogSeeder::class);
        foreach (Setting::defaults() as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
        $email = env('SUPER_ADMIN_EMAIL', 'admin@sananbattery.local');
        $password = env('SUPER_ADMIN_PASSWORD');
        if ($password || ! app()->environment('production')) {
            $admin = User::query()->firstOrNew(['email' => $email]);
            $admin->name = env('SUPER_ADMIN_NAME', 'Super Admin');
            $admin->is_active = true;
            if (! $admin->exists || $password) {
                $admin->password = Hash::make($password ?: 'password');
            }
            $admin->save();
            $admin->syncRoles(['Super Admin']);
        }
        if (env('SEED_DEMO', false) && ! app()->environment('production')) {
            foreach ([['Manager','manager@sananbattery.local','Manager'],['Salesman','salesman@sananbattery.local','Salesman'],['Accountant','accountant@sananbattery.local','Accountant'],['Storekeeper','storekeeper@sananbattery.local','Storekeeper']] as [$name,$demoEmail,$role]) {
                $user = User::query()->updateOrCreate(['email'=>$demoEmail],['name'=>$name,'password'=>Hash::make('password'),'is_active'=>true]);
                $user->syncRoles([$role]);
            }
        }
    }
}
