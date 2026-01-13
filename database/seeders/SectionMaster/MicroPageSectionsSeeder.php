<?php

namespace Database\Seeders\SectionMaster;

use App\Models\SectionMaster;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MicroPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // key_officials
        SectionMaster::updateOrCreate(
            ['section_key' => 'key_officials_leader'],
            [
                'section_name' => 'Key Officials Leader',
                'form_schema' => json_encode([
                    [
                        "group" => "leader",
                        "fields" => [
                            ["type"=>"image","name"=>"img","label"=>"Leader Photo"],
                            ["type"=>"text","name"=>"name","label"=>"Leader Name"],
                            ["type"=>"text","name"=>"designation","label"=>"Designation"],
                            ["type"=>"text","name"=>"department","label"=>"Department"],
                            ["type"=>"text","name"=>"email","label"=>"Email"]
                        ]
                    ],
                    [
                        "group" => "description",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"text","label"=>"Description Paragraph"]
                        ]
                    ],
                    [
                        "group" => "officials",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"image","name"=>"img","label"=>"Photo"],
                            ["type"=>"text","name"=>"name","label"=>"Name"],
                            ["type"=>"text","name"=>"designation","label"=>"Designation"],
                            ["type"=>"text","name"=>"email","label"=>"Email"]
                        ]
                    ]
                ]),
                'view_file' => 'micro-pages.key-officials-leader',
                'status' => 1
            ]
        );  

    }
}