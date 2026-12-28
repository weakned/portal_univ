<?php
namespace Database\Seeders;

use App\Models\{User, AcademicEvent, News, Announcement};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD') ?: throw new \RuntimeException('Isi ADMIN_PASSWORD di .env');
        $u = new User;
        $u->forceFill(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => Hash::make($password), 'role' => 'super_admin'])->save();

        AcademicEvent::create(['user_id' => $u->id, 'title' => 'Perkuliahan Semester Ganjil', 'academic_year' => '2026/2027', 'semester' => 'ganjil', 'start_date' => '2026-09-01', 'end_date' => '2026-12-18']);
        AcademicEvent::create(['user_id' => $u->id, 'title' => 'Pengisian KRS Semester Genap', 'academic_year' => '2026/2027', 'semester' => 'genap', 'start_date' => '2027-01-25']);
        News::create(['user_id' => $u->id, 'title' => 'Selamat Datang', 'slug' => 'selamat-datang', 'content' => 'Contoh berita.', 'published_at' => now()]);
        Announcement::create(['user_id' => $u->id, 'title' => 'Registrasi Ulang', 'content' => 'Contoh pengumuman.', 'published_at' => now()]);

        foreach (['sambutan' => 'Selamat datang di Universitas Negeri Nusantara.', 'visi' => 'Menjadi universitas unggul.', 'misi' => 'Pendidikan, penelitian, dan pengabdian.', 'footer' => 'Universitas Negeri Nusantara (fiktif)'] as $k => $v) {
            DB::table('site_settings')->insert(['key' => $k, 'value' => $v]);
        }
        $f = DB::table('faculties')->insertGetId(['name' => 'Fakultas Teknik']);
        DB::table('study_programs')->insert(['faculty_id' => $f, 'name' => 'Teknik Informatika', 'level' => 'S1']);
        DB::table('facilities')->insert(['name' => 'Perpustakaan', 'description' => 'Ruang baca dan koleksi digital.']);
    }
}
