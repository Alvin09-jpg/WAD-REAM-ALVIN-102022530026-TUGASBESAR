<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->buatAkun('admin', 'admin@toko.test', 'admin');
        $this->buatAkun('user', 'user@toko.test', 'user');
    }

    private function buatAkun(string $nama, string $email, string $role): void
    {
        $u = User::firstOrNew(['email' => $email]);
        $u->name     = $nama;
        $u->password = 'password123';
        $u->role     = $role;
        $u->save();
    }
}
