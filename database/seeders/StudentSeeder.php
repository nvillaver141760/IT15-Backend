<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Information Technology', 'Mathematics',
            'Science', 'English', 'Business', 'Social Sciences'
        ];

        $courseCodes = [
            'IT101', 'IT201', 'IT202', 'IT301', 'IT302',
            'IT401', 'IT15', 'MATH101', 'MATH102', 'MATH201',
            'MATH202', 'SCI101', 'SCI102', 'SCI103', 'ENG101',
            'ENG102', 'BUS101', 'BUS102', 'BUS201', 'PE101',
            'NSTP101', 'SOC101'
        ];

        $genders = ['Male', 'Female'];

        $firstNames = [
            'Juan', 'Maria', 'Jose', 'Ana', 'Carlos',
            'Rosa', 'Miguel', 'Elena', 'Pedro', 'Sofia',
            'Luis', 'Carmen', 'Rafael', 'Isabel', 'Antonio',
            'Patricia', 'Fernando', 'Lucia', 'Roberto', 'Gabriela',
            'Eduardo', 'Valentina', 'Ricardo', 'Andrea', 'Christian',
            'Kristine', 'John', 'Mary', 'Kevin', 'Liza'
        ];

        $lastNames = [
            'Santos', 'Reyes', 'Cruz', 'Bautista', 'Ocampo',
            'Garcia', 'Mendoza', 'Torres', 'Castillo', 'Ramos',
            'Flores', 'Morales', 'Dela Cruz', 'Villanueva', 'Aquino',
            'Pascual', 'Magno', 'Santiago', 'Ignacio', 'Navarro'
        ];

        for ($i = 1; $i <= 500; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName  = $lastNames[array_rand($lastNames)];
            $startDate = strtotime('-2 years');
            $endDate   = strtotime('now');

            Student::create([
                'name'            => $firstName . ' ' . $lastName,
                'email'           => strtolower($firstName . '.' . $lastName . $i . '@school.edu'),
                'gender'          => $genders[array_rand($genders)],
                'age'             => rand(16, 25),
                'department'      => $departments[array_rand($departments)],
                'course_code'     => $courseCodes[array_rand($courseCodes)],
                'enrollment_date' => date('Y-m-d', rand($startDate, $endDate)),
            ]);
        }
    }
}