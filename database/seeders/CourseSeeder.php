<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['name' => 'Introduction to Programming',  'code' => 'IT101',   'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Data Structures',               'code' => 'IT201',   'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Database Management',           'code' => 'IT202',   'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Web Development',               'code' => 'IT301',   'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Network Fundamentals',          'code' => 'IT302',   'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Software Engineering',          'code' => 'IT401',   'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Integrative Programming',       'code' => 'IT15',    'department' => 'Information Technology', 'credits' => 3],
            ['name' => 'Calculus I',                    'code' => 'MATH101', 'department' => 'Mathematics',            'credits' => 4],
            ['name' => 'Calculus II',                   'code' => 'MATH102', 'department' => 'Mathematics',            'credits' => 4],
            ['name' => 'Discrete Mathematics',          'code' => 'MATH201', 'department' => 'Mathematics',            'credits' => 3],
            ['name' => 'Statistics',                    'code' => 'MATH202', 'department' => 'Mathematics',            'credits' => 3],
            ['name' => 'Physics I',                     'code' => 'SCI101',  'department' => 'Science',                'credits' => 4],
            ['name' => 'Chemistry',                     'code' => 'SCI102',  'department' => 'Science',                'credits' => 4],
            ['name' => 'Biology',                       'code' => 'SCI103',  'department' => 'Science',                'credits' => 3],
            ['name' => 'English Communication',         'code' => 'ENG101',  'department' => 'English',                'credits' => 3],
            ['name' => 'Technical Writing',             'code' => 'ENG102',  'department' => 'English',                'credits' => 3],
            ['name' => 'Principles of Management',      'code' => 'BUS101',  'department' => 'Business',               'credits' => 3],
            ['name' => 'Financial Accounting',          'code' => 'BUS102',  'department' => 'Business',               'credits' => 3],
            ['name' => 'Marketing Management',          'code' => 'BUS201',  'department' => 'Business',               'credits' => 3],
            ['name' => 'Physical Education I',          'code' => 'PE101',   'department' => 'Physical Education',     'credits' => 2],
            ['name' => 'NSTP',                          'code' => 'NSTP101', 'department' => 'Social Sciences',        'credits' => 3],
            ['name' => 'Philippine History',            'code' => 'SOC101',  'department' => 'Social Sciences',        'credits' => 3],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}