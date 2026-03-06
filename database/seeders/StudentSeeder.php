<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $students = [
            ['name' => 'Arjun Sharma', 'student_id' => 'STU001', 'email' => 'arjun@student.edu', 'phone' => '9876543210', 'hostel_block' => 'A', 'floor_number' => '2', 'room_number' => '204', 'mess_balance' => 1500.00],
            ['name' => 'Priya Patel', 'student_id' => 'STU002', 'email' => 'priya@student.edu', 'phone' => '9876543211', 'hostel_block' => 'B', 'floor_number' => '1', 'room_number' => '105', 'mess_balance' => 800.00],
            ['name' => 'Rahul Verma', 'student_id' => 'STU003', 'email' => 'rahul@student.edu', 'phone' => '9876543212', 'hostel_block' => 'A', 'floor_number' => '3', 'room_number' => '310', 'mess_balance' => 2000.00],
            ['name' => 'Sneha Gupta', 'student_id' => 'STU004', 'email' => 'sneha@student.edu', 'phone' => '9876543213', 'hostel_block' => 'C', 'floor_number' => '2', 'room_number' => '212', 'mess_balance' => 350.00],
            ['name' => 'Karan Singh', 'student_id' => 'STU005', 'email' => 'karan@student.edu', 'phone' => '9876543214', 'hostel_block' => 'B', 'floor_number' => '3', 'room_number' => '308', 'mess_balance' => 1200.00],
            ['name' => 'Ananya Rao', 'student_id' => 'STU006', 'email' => 'ananya@student.edu', 'phone' => '9876543215', 'hostel_block' => 'D', 'floor_number' => '1', 'room_number' => '101', 'mess_balance' => 900.00],
            ['name' => 'Vikram Nair', 'student_id' => 'STU007', 'email' => 'vikram@student.edu', 'phone' => '9876543216', 'hostel_block' => 'A', 'floor_number' => '4', 'room_number' => '402', 'mess_balance' => 600.00],
            ['name' => 'Divya Menon', 'student_id' => 'STU008', 'email' => 'divya@student.edu', 'phone' => '9876543217', 'hostel_block' => 'C', 'floor_number' => '3', 'room_number' => '315', 'mess_balance' => 1800.00],
            ['name' => 'Aditya Kumar', 'student_id' => 'STU009', 'email' => 'aditya@student.edu', 'phone' => '9876543218', 'hostel_block' => 'B', 'floor_number' => '2', 'room_number' => '206', 'mess_balance' => 250.00],
            ['name' => 'Pooja Iyer', 'student_id' => 'STU010', 'email' => 'pooja@student.edu', 'phone' => '9876543219', 'hostel_block' => 'D', 'floor_number' => '2', 'room_number' => '220', 'mess_balance' => 3000.00],
            ['name' => 'Nikhil Joshi', 'student_id' => 'STU011', 'email' => 'nikhil@student.edu', 'phone' => '9876543220', 'hostel_block' => 'A', 'floor_number' => '1', 'room_number' => '108', 'mess_balance' => 700.00],
            ['name' => 'Meera Shah', 'student_id' => 'STU012', 'email' => 'meera@student.edu', 'phone' => '9876543221', 'hostel_block' => 'C', 'floor_number' => '1', 'room_number' => '112', 'mess_balance' => 1100.00],
            ['name' => 'Rohit Reddy', 'student_id' => 'STU013', 'email' => 'rohit@student.edu', 'phone' => '9876543222', 'hostel_block' => 'B', 'floor_number' => '4', 'room_number' => '401', 'mess_balance' => 450.00],
            ['name' => 'Kavita Saxena', 'student_id' => 'STU014', 'email' => 'kavita@student.edu', 'phone' => '9876543223', 'hostel_block' => 'D', 'floor_number' => '3', 'room_number' => '302', 'mess_balance' => 2200.00],
            ['name' => 'Siddharth Bose', 'student_id' => 'STU015', 'email' => 'sid@student.edu', 'phone' => '9876543224', 'hostel_block' => 'A', 'floor_number' => '2', 'room_number' => '215', 'mess_balance' => 980.00],
        ];

        foreach ($students as $student) {
            Student::create(array_merge($student, ['password' => Hash::make('student123')]));
        }
    }
}