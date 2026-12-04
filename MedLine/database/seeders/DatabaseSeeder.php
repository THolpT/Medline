<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }

        User::firstOrNew(['login' => 'administrator'])->forceFill([
            'lastname' => 'Администратор',
            'firstname' => 'MedLine',
            'tel' => '+70000000000',
            'email' => 'admin@medline.local',
            'password' => 'administrator',
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();

        $doctors = [
            'Терапевт' => ['Смирнова Анна Сергеевна', 'Кузнецов Дмитрий Олегович'],
            'Стоматолог' => ['Попова Елена Викторовна', 'Соколов Михаил Андреевич'],
            'Дерматолог' => ['Иванова Ольга Петровна', 'Морозов Артём Игоревич'],
            'Невролог' => ['Фёдорова Мария Алексеевна', 'Волков Сергей Николаевич'],
        ];

        foreach ($doctors as $specialization => $names) {
            foreach ($names as $fullname) {
                Doctor::firstOrCreate([
                    'fullname' => $fullname,
                    'specialization' => $specialization,
                ]);
            }
        }
    }
}
