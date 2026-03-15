<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $courseIds = Course::pluck('id')->toArray();

        $firstNames = ['Juan', 'Maria', 'Jose', 'Ana', 'Pedro', 'Rosa', 'Carlos', 'Linda',
                       'Miguel', 'Sandra', 'Luis', 'Carmen', 'Antonio', 'Patricia', 'Ramon',
                       'Gloria', 'Eduardo', 'Teresa', 'Fernando', 'Luz', 'Ricardo', 'Marites',
                       'Angelo', 'Kristine', 'Mark', 'Jessa', 'Ryan', 'Nicole', 'John', 'Mary'];

        $lastNames = ['Santos', 'Reyes', 'Cruz', 'Garcia', 'Mendoza', 'Torres', 'Flores',
                      'Rivera', 'Gomez', 'Diaz', 'Lopez', 'Martinez', 'Rodriguez', 'Dela Cruz',
                      'Ramos', 'Aquino', 'Bautista', 'Villanueva', 'Castillo', 'Morales'];

        $genders = ['Male', 'Female'];
        $statuses = ['Active', 'Inactive', 'Graduated', 'Dropped'];

        $students = [];
        for ($i = 1; $i <= 500; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $year = rand(2021, 2024);
            $month = rand(1, 12);
            $day = rand(1, 28);

            $students[] = [
                'student_id'      => sprintf('2024-%05d', $i),
                'first_name'      => $firstName,
                'last_name'       => $lastName,
                'email'           => strtolower($firstName . '.' . $lastName . $i . '@school.edu'),
                'gender'          => $genders[array_rand($genders)],
                'birthdate'       => date('Y-m-d', mktime(0, 0, 0, rand(1,12), rand(1,28), rand(1998, 2005))),
                'address'         => 'Zamboanga City',
                'contact_number'  => '09' . rand(100000000, 999999999),
                'course_id'       => $courseIds[array_rand($courseIds)],
                'year_level'      => rand(1, 4),
                'status'          => $statuses[array_rand($statuses)],
                'enrollment_date' => "$year-$month-$day",
                'created_at'      => now(),
                'updated_at'      => now(),
            ];
        }

        // Insert in chunks of 100 para faster
        foreach (array_chunk($students, 100) as $chunk) {
            Student::insert($chunk);
        }
    }
}