<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['user_login' => 'admin']);

        $admin->user_password = Hash::make('Password1');
        $admin->user_mail = 'admin@example.com';
        $admin->role = 'admin';

        // user_compte_id est unique : on ne réutilise jamais celui d'un autre compte.
        if (! $admin->exists) {
            $admin->user_compte_id = ((int) User::max('user_compte_id')) + 1;
        }

        $admin->save();

        $this->call([
            ProduitSeeder::class,
        ]);
    }
}
