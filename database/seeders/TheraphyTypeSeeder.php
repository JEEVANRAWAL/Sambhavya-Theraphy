<?php

namespace Database\Seeders;

use App\Models\Theraphy_type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TheraphyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $data = [[
                'name' => 'Individual',
                'label' => 'For myself',
            ],
            [
                'name'=> 'Couples',
                'label'=> 'For me and my partner',
            ],
            [
                'name'=> 'Teen',
                'label'=> 'For my child',
            ]
            ];
            
        foreach($data as $item){

            Theraphy_type::create($item);
        }
    }
}
