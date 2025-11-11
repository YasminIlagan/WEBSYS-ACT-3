<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing user if any
        User::truncate();
        
        // Create user with ORIGINAL resume data from InitialUserSeeder
        User::create([
            'name' => 'Yasmin Ivy M. Ilagan',
            'email' => '23-03792@g.batstate-u.edu.ph',
            'password' => Hash::make('yasminivy'),
            'phone' => '09551584360',
            'address' => 'Mapulo, Taysan, Batangas',
            'birthday' => 'December 27, 2004',
            'age' => 20,
            'github' => 'https://github.com/YasminIlagan',
            'course' => 'Bachelor of Science in Computer Science',
            'objective' => "A motivated Computer Science student eager to apply programming and problem-solving skills in real-world projects, while continuously learning and contributing to innovative solutions. My goal is to develop impactful applications that make people's lives easier.",
            'skills' => "Python (basic)\nJavaScript (basic)\nPHP\nHTML & CSS\nMicrosoft Office\nTeamwork\nCommunication",
            'education' => "Elementary: Taysan Central School, Taysan, Batangas (2011 - 2016)\nJunior High: Our Lady of Mercy Academy Inc., Taysan, Batangas (2017 - 2020)\nSenior High: Our Lady of Mercy Academy Inc., Taysan, Batangas (2020 - 2023)\nCollege: Batangas State University TNEU - Alangilan Campus (2023 - 2027)",
            'achievements' => "Junior Philippine Computer Society - Member\nAssociation of Committed Computer Science Students - Member\nDean's Lister",
            'projects' => "Mental Health Journal App (Java, OOP concepts, DBMS integration)\nSmart Parking System (Arduino, Physics-driven innovation)\nGreenhouse Gas Tracker (Web app for carbon footprint tracking)",
            'certifications' => "Introduction to Python – Coursera\nWeb Development Bootcamp – Udemy\nDatabase Management Basics – SoloLearn",
            'hobbies' => "Coding small projects\nReading\nSolving Problems\nCooking and Baking\nVolunteering",
            'photo' => null,
        ]);
    }
}
