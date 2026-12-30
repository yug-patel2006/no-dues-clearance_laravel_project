<?php

namespace Database\Seeders;

use App\Models\NoDue;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            ['student_name'=>'Aarav Patel','enrollment_no'=>'BCA2024001','department'=>'BCA','semester'=>6,'email'=>'aarav@example.com','dues_type'=>'Library','amount'=>0,'status'=>'Cleared','remarks'=>'All library books returned.'],
            ['student_name'=>'Diya Shah','enrollment_no'=>'BCA2024002','department'=>'BCA','semester'=>6,'email'=>'diya@example.com','dues_type'=>'Laboratory','amount'=>750,'status'=>'Pending','remarks'=>'Lab equipment charge pending.'],
            ['student_name'=>'Rohan Mehta','enrollment_no'=>'BSC2023015','department'=>'B.Sc IT','semester'=>4,'email'=>'rohan@example.com','dues_type'=>'Fees','amount'=>2500,'status'=>'Pending','remarks'=>'Please verify fee receipt.'],
            ['student_name'=>'Anaya Desai','enrollment_no'=>'BBA2023021','department'=>'BBA','semester'=>4,'email'=>'anaya@example.com','dues_type'=>'Sports','amount'=>0,'status'=>'Cleared','remarks'=>'Sports department approved.'],
            ['student_name'=>'Vivaan Joshi','enrollment_no'=>'MCA2025008','department'=>'MCA','semester'=>2,'email'=>'vivaan@example.com','dues_type'=>'Hostel','amount'=>1200,'status'=>'Rejected','remarks'=>'Hostel room inventory not submitted.'],
            ['student_name'=>'Myra Trivedi','enrollment_no'=>'BCA2024010','department'=>'BCA','semester'=>6,'email'=>'myra@example.com','dues_type'=>'Other','amount'=>300,'status'=>'Pending','remarks'=>'Department approval awaited.'],
        ];

        foreach ($records as $record) {
            NoDue::updateOrCreate(['enrollment_no' => $record['enrollment_no'], 'dues_type' => $record['dues_type']], $record);
        }
    }
}
