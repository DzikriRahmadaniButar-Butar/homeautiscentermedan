<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Student;
use App\Models\Goal;
use App\Models\Activity;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Therapist 1',
            'email' => 'test@example.com',
            'password' => 'password',
            'role' => 'therapist',
        ]);

        User::factory()->create([
            'name' => 'Admin 1',
            'email' => 'Admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Admin 2',
            'email' => 'admin2@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Therapist 2',
            'email' => 'therapist2@example.com',
            'password' => 'password',
            'role' => 'therapist',
        ]);

        User::factory()->create([
            'name' => 'Zack7',
            'email' => 'zack7@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);


        // Create students
        $student1 = Student::create([
            'name' => 'Budi Santoso',
            'age' => 7,
            'parent_name' => 'Ibu Sari',
            'address' => 'Jl. Mawar No. 10, Jakarta',
            'access_code' => 'BUDI123'
        ]);

        $student2 = Student::create([
            'name' => 'Mahar Dika',
            'age' => 8,
            'parent_name' => 'Ibu Rina',
            'address' => 'Jl. Melati No. 5, Bandung',
            'access_code' => 'DIKA456'
        ]);

        // Create goals for student1
        $goal1 = Goal::create([
            'student_id' => $student1->id,
            'title' => 'Meningkatkan Komunikasi',
            'description' => 'Membantu anak untuk lebih aktif berkomunikasi dan mengekspresikan keinginannya',
            'short_term_goals' => "Menyapa orang lain\nMengungkapkan kebutuhan dasar\nBercerita pengalaman sederhana"
        ]);

        // Create goals for student2
        $goal2 = Goal::create([
            'student_id' => $student2->id,
            'title' => 'Goal Untuk Dika - Tujuan 1',
            'description' => 'Meningkatkan kemampuan fokus dan konsentrasi',
            'short_term_goals' => "Dapat fokus selama 10 menit\nMenyelesaikan tugas sederhana\nMengikuti instruksi satu langkah"
        ]);

        // Create activities
        Activity::create([
            'student_id' => $student1->id,
            'goal_id' => $goal1->id,
            'description' => 'Role play menyapa teman di sekolah. Menggunakan boneka dan scenario sekolah.',
            'date' => now()->subDays(2),
            'status' => true
        ]);

        Activity::create([
            'student_id' => $student2->id,
            'goal_id' => $goal2->id,
            'description' => 'jlajslasija sjalsjalsj lasjla...',
            'date' => now()->subDays(1),
            'status' => false
        ]);
    }
}
