<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== 1. BUAT AKUN ADMIN ====================
        User::create([
            'nuptk' => '1234567890123456',
            'nama' => 'Administrator Utama',
            'role' => 'admin',
            'wali_kelas' => null, // Admin bukan wali kelas
            'password' => bcrypt('admin123')
        ]);

        // ==================== 2. BUAT 3 AKUN GURU ====================
        $gurus = [
            [
                'nuptk' => '1111222233334444',
                'nama' => 'Guru Wali Kelas X',
                'role' => 'guru',
                'wali_kelas' => 'X',
                'password' => bcrypt('guru123')
            ],
            [
                'nuptk' => '5555666677778888',
                'nama' => 'Guru Wali Kelas XI', 
                'role' => 'guru',
                'wali_kelas' => 'XI',
                'password' => bcrypt('guru123')
            ],
            [
                'nuptk' => '9999000011112222',
                'nama' => 'Guru Wali Kelas XII',
                'role' => 'guru',
                'wali_kelas' => 'XII',
                'password' => bcrypt('guru123')
            ]
        ];

        foreach ($gurus as $guru) {
            User::create($guru);
        }

        // ==================== 3. INFORMASI LOGIN ====================
        $this->command->info('✅ BERHASIL membuat data awal InSchool:');
        $this->command->info('——————————————————————————————');
        $this->command->info('👑 ADMIN:');
        $this->command->info('   NUPTK      : 1234567890123456');
        $this->command->info('   Password   : admin123');
        $this->command->info('——————————————————————————————');
        $this->command->info('👨‍🏫 GURU (Password semua: guru123):');
        $this->command->info('   • Wali Kelas X  : NUPTK 1111222233334444');
        $this->command->info('   • Wali Kelas XI : NUPTK 5555666677778888');
        $this->command->info('   • Wali Kelas XII: NUPTK 9999000011112222');
        $this->command->info('——————————————————————————————');
        $this->command->info('💡 Akses login di: http://inschool.test/login');
    }
}