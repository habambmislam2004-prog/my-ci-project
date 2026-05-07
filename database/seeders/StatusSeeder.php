<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run()
    {
        Status::insert([
            ['name' => 'Pending','color' => 'yellow'],
            ['name' => 'In Progress','color' => 'blue'],
            ['name' => 'Completed','color' => 'green'],
        ]);
    }
}

