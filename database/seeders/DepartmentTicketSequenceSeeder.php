<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DepartmentTicketSequence;
use Modules\Department\Models\Department;

class DepartmentTicketSequenceSeeder extends Seeder
{
    public function run()
    {
        $year = date('Y');
        $departments = Department::all();

        foreach ($departments as $department) {
            DepartmentTicketSequence::firstOrCreate([
                'department_id' => $department->id,
                'year' => $year,
            ], [
                'sequence' => 0,
            ]);
        }

        $this->command->info('Department ticket sequences initialized for ' . $year);
    }
}
