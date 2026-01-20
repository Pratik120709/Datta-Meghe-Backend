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
        
        // multi micro-pages 
        SectionMaster::updateOrCreate(
            ['section_key' => 'micro_content_section'],
            [
                'section_name' => 'micro – Content Flow (Excel Table)',
                'form_schema' => json_encode([

                    [
                        "group" => "content_blocks",
                        "repeatable" => true,
                        "label" => "Content Blocks",
                        "fields" => [

                            // BLOCK TYPE
                            [
                                "type" => "select",
                                "name" => "type",
                                "label" => "Block Type",
                                "options" => [
                                    "heading",
                                    "paragraph",
                                    "table_excel"
                                ]
                            ],

                            // HEADING
                            [
                                "type" => "text",
                                "name" => "heading_value",
                                "label" => "Heading Text",
                                "show_if" => [
                                    "type" => "heading"
                                ]
                            ],

                            // PARAGRAPH
                            [
                                "type" => "textarea",
                                "name" => "paragraph_value",
                                "label" => "Paragraph Content (HTML allowed)",
                                "show_if" => [
                                    "type" => "paragraph"
                                ]
                            ],

                             // img
                            [
                                "type" => "image",
                                "name" => "img",
                                "label" => "images",
                                "show_if" => [
                                    "type" => "image"
                                ]
                            ],

                            // TABLE (EXCEL)
                            [
                                "type" => "file",
                                "name" => "excel_file",
                                "label" => "Upload Excel File (for Table)",
                                "accept" => ".xlsx,.xls",
                                "show_if" => [
                                    "type" => "table_excel"
                                ]
                            ]
                        ]
                    ]

                ]),
            'view_file' => 'micro-pages.micro-content',
                'status' => 1
            ]
        );



    }
}