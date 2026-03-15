<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'BSIT',    'name' => 'BS Information Technology',  'department' => 'ICT'],
            ['code' => 'BSCS',    'name' => 'BS Computer Science',        'department' => 'ICT'],
            ['code' => 'BSIS',    'name' => 'BS Information Systems',     'department' => 'ICT'],
            ['code' => 'BSCpE',   'name' => 'BS Computer Engineering',    'department' => 'Engineering'],
            ['code' => 'BSECE',   'name' => 'BS Electronics Engineering', 'department' => 'Engineering'],
            ['code' => 'BSCE',    'name' => 'BS Civil Engineering',       'department' => 'Engineering'],
            ['code' => 'BSME',    'name' => 'BS Mechanical Engineering',  'department' => 'Engineering'],
            ['code' => 'BSEE',    'name' => 'BS Electrical Engineering',  'department' => 'Engineering'],
            ['code' => 'BSN',     'name' => 'BS Nursing',                 'department' => 'Health Sciences'],
            ['code' => 'BSPh',    'name' => 'BS Pharmacy',                'department' => 'Health Sciences'],
            ['code' => 'BSMT',    'name' => 'BS Medical Technology',      'department' => 'Health Sciences'],
            ['code' => 'BSBio',   'name' => 'BS Biology',                 'department' => 'Sciences'],
            ['code' => 'BSMath',  'name' => 'BS Mathematics',             'department' => 'Sciences'],
            ['code' => 'BSPhy',   'name' => 'BS Physics',                 'department' => 'Sciences'],
            ['code' => 'BSBA',    'name' => 'BS Business Administration', 'department' => 'Business'],
            ['code' => 'BSA',     'name' => 'BS Accountancy',             'department' => 'Business'],
            ['code' => 'BSMM',    'name' => 'BS Marketing Management',    'department' => 'Business'],
            ['code' => 'BSTM',    'name' => 'BS Tourism Management',      'department' => 'Tourism'],
            ['code' => 'BSHM',    'name' => 'BS Hospitality Management',  'department' => 'Tourism'],
            ['code' => 'BSED',    'name' => 'BS Education',               'department' => 'Education'],
            ['code' => 'BSSED',   'name' => 'BS Secondary Education',     'department' => 'Education'],
            ['code' => 'BSPsych', 'name' => 'BS Psychology',              'department' => 'Social Sciences'],
            ['code' => 'BSSW',    'name' => 'BS Social Work',             'department' => 'Social Sciences'],
            ['code' => 'BSArch',  'name' => 'BS Architecture',            'department' => 'Architecture'],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                [
                    'name' => $course['name'],
                    'department' => $course['department'],
                ]
            );
        }
    }
}