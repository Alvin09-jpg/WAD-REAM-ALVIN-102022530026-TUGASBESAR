<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->buatAkun('Admin', 'admin@toko.test', 'admin');
        $this->buatAkun('User Biasa', 'user@toko.test', 'user');
    }

    // Aman dijalankan berkali-kali (tidak membuat duplikat)
    private function buatAkun(string $nama, string $email, string $role): void
    {
        $u = User::firstOrNew(['email' => $email]);
        $u->name     = $nama;
        $u->password = 'password123'; // di-hash otomatis oleh cast 'hashed'
        $u->role     = $role;
        $u->save();
    }
}
