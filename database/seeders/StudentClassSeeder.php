<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentClass;

class StudentClassSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [

            ['name' => 'Class 9', 'type' => 'school'],
            ['name' => 'Class 10', 'type' => 'school'],
            ['name' => 'First Year', 'type' => 'school'],
            ['name' => 'Second Year', 'type' => 'school'],

            ['name' => 'Web Development', 'type' => 'computer'],
            ['name' => 'Graphic Designing', 'type' => 'computer'],

            ['name' => 'English Language', 'type' => 'language'],
            ['name' => 'IELTS Preparation', 'type' => 'language'],

        ];

        foreach($classes as $class){

            StudentClass::create($class);

        }
    }
}