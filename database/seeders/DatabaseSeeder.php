<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('bidangs')->insert([

            [
                'nama_bidang' => 'PAUD'
            ],

            [
                'nama_bidang' => 'SD'
            ],

            [
                'nama_bidang' => 'SMP'
            ],

            [
                'nama_bidang' => 'Ketenagaan'
            ],

            [
                'nama_bidang' => 'Kasubag'
            ],

            [
                'nama_bidang' => 'Kebudayaan'
            ],

            [
                'nama_bidang' => 'Sekretariat'
            ],

        ]);
    }
}