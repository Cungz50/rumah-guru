# Rumah Guru - Sistem Rekomendasi Penempatan Guru

Aplikasi web untuk mencari dan merekomendasikan guru les privat berdasarkan preferensi siswa.
Dibuat pake Laravel + Blade + Tailwind CSS. Simpel aja, ga pake React/Vue ribet-ribet.

## Fitur

- Login & Register (admin, guru, siswa)
- Dashboard beda tiap role
- Guru bisa isi profil (mata pelajaran, jenjang, harga, dll)
- Admin approve/reject profil guru
- Siswa isi preferensi lalu dapet rekomendasi guru otomatis
- Scoring engine: content-based + rule-based matching

## Akun Default

- Admin: admin@gmail.com / admin123
- Guru: budi@gmail.com / guru123
- Siswa: andi@gmail.com / siswa123

## Teknologi

- PHP 8.2+
- Laravel 12
- Tailwind CSS
- Alpine.js
- MySQL / SQLite
- Template dasar: TailAdmin Starter Kit

## Struktur Singkat

```
app/
  Controllers/
    DashboardController.php     -> dashboard per role
    StudentController.php       -> scoring engine + cari guru
    TeacherProfileController.php -> form profil guru
    StudentPreferenceController.php -> preferensi siswa
  Models/
    User.php                    -> user + role
    TeacherProfile.php          -> profil guru
    StudentPreference.php       -> preferensi siswa
  Helpers/
    MenuHelper.php              -> sidebar menu per role
```

## Scoring Engine

Sistem rekomendasi pake hybrid approach (content-based + rule-based):

- Subject match: 40 poin
- Jenjang match: 25 poin
- Harga dalam budget: 20 poin + bonus proporsional
- Availability match: 15 poin
- Gender match: 10 poin
- Combo bonus (subject + jenjang): 20 poin
- Experience bonus: max 10 poin

Total skor diurutkan dari tertinggi, jadi siswa dapet guru paling cocok di atas.
