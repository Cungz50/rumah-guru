<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TeacherProfile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'role' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
        ]);

        // Guru + profil
        $guruData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'subject' => 'Matematika',
                'experience' => '5 tahun',
                'education' => 'S1 Pendidikan Matematika',
                'price' => 75000,
                'availability' => 'Senin, Rabu, Jumat',
                'gender' => 'laki-laki',
                'jenjang' => 'SMA',
                'detail' => 'Berpengalaman mengajar siswa olimpiade matematika',
                'status' => 'approved',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@gmail.com',
                'subject' => 'Bahasa Inggris',
                'experience' => '3 tahun',
                'education' => 'S1 Sastra Inggris',
                'price' => 60000,
                'availability' => 'Selasa, Kamis, Sabtu',
                'gender' => 'perempuan',
                'jenjang' => 'SMP',
                'detail' => 'Fokus pada speaking dan grammar',
                'status' => 'approved',
            ],
            [
                'name' => 'Ahmad Rizky',
                'email' => 'ahmad@gmail.com',
                'subject' => 'Fisika',
                'experience' => '7 tahun',
                'education' => 'S2 Fisika',
                'price' => 100000,
                'availability' => 'Senin, Selasa, Rabu',
                'gender' => 'laki-laki',
                'jenjang' => 'SMA',
                'detail' => 'Spesialis persiapan UTBK dan olimpiade sains',
                'status' => 'approved',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@gmail.com',
                'subject' => 'Matematika',
                'experience' => '2 tahun',
                'education' => 'S1 Matematika',
                'price' => 50000,
                'availability' => 'Sabtu, Minggu',
                'gender' => 'perempuan',
                'jenjang' => 'SD',
                'detail' => 'Sabar mengajar anak-anak, metode fun learning',
                'status' => 'approved',
            ],
            [
                'name' => 'Reza Pratama',
                'email' => 'reza@gmail.com',
                'subject' => 'Kimia',
                'experience' => '4 tahun',
                'education' => 'S1 Kimia',
                'price' => 80000,
                'availability' => 'Senin, Kamis, Sabtu',
                'gender' => 'laki-laki',
                'jenjang' => 'SMA',
                'detail' => 'Mengajar dengan pendekatan eksperimen praktis',
                'status' => 'approved',
            ],
            [
                'name' => 'Nur Haliza',
                'email' => 'haliza@gmail.com',
                'subject' => 'Bahasa Inggris',
                'experience' => '6 tahun',
                'education' => 'S2 Linguistik',
                'price' => 90000,
                'availability' => 'Senin, Rabu, Jumat',
                'gender' => 'perempuan',
                'jenjang' => 'SMA',
                'detail' => 'IELTS preparation dan academic writing',
                'status' => 'approved',
            ],
            [
                'name' => 'Irfan Hakim',
                'email' => 'irfan@gmail.com',
                'subject' => 'Biologi',
                'experience' => '1 tahun',
                'education' => 'S1 Biologi',
                'price' => 45000,
                'availability' => 'Selasa, Kamis',
                'gender' => 'laki-laki',
                'jenjang' => 'SMP',
                'detail' => 'Fresh graduate, semangat mengajar tinggi',
                'status' => 'pending',
            ],
        ];

        foreach ($guruData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'role' => 'guru',
                'email' => $data['email'],
                'password' => bcrypt('guru123'),
            ]);

            TeacherProfile::create([
                'user_id' => $user->id,
                'subject' => $data['subject'],
                'experience' => $data['experience'],
                'education' => $data['education'],
                'price' => $data['price'],
                'availability' => $data['availability'],
                'gender' => $data['gender'],
                'jenjang' => $data['jenjang'],
                'detail' => $data['detail'],
                'status' => $data['status'],
            ]);
        }

        // Siswa
        $siswaData = [
            ['name' => 'Andi Wijaya', 'email' => 'andi@gmail.com'],
            ['name' => 'Maya Putri', 'email' => 'maya@gmail.com'],
            ['name' => 'Dimas Arya', 'email' => 'dimas@gmail.com'],
        ];

        foreach ($siswaData as $data) {
            User::create([
                'name' => $data['name'],
                'role' => 'siswa',
                'email' => $data['email'],
                'password' => bcrypt('siswa123'),
            ]);
        }
    }
}