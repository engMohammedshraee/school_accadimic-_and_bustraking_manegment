<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\User;
use App\Models\Grade;
use App\Models\Stage;
use App\Models\School;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;

use App\Models\Guardian;

use App\Models\BloodGroup;
use App\Models\GuardianStudent;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\GradeSeeder;
use Database\Seeders\StageSeeder;
use Database\Seeders\SchoolSeeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        BloodGroup::factory(8)->create();

        $this->call([

            // SchoolSeeder::class,
            // UserSeeder::class,
            // TeacherSeeder::class,
            // StageSeeder::class,
            GradeSeeder::class,
        ]);
    }
}
