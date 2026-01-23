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


        // Univarsal section
        SectionMaster::updateOrCreate(
            ['section_key' => 'training_placement_cell'],
            [
                'section_name' => 'Training & Placement Cell',
                'form_schema' => json_encode([
                    [
                        "group" => "sections",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Section Title"
                            ],

                            // ================= CONTENT FLOW =================
                            [
                                "type" => "content_flow",
                                "name" => "content_flow",
                                "repeatable" => true,
                                "label" => "Content Blocks",
                                "blocks" => [

                                    // ===== DEAN SECTION =====
                                    [
                                        "block_type" => "dean_section",
                                        "label" => "Dean Section",
                                        "fields" => [
                                            [
                                                "type" => "text",
                                                "name" => "dean_name",
                                                "label" => "Dean Name"
                                            ],
                                            [
                                                "type" => "text",
                                                "name" => "designation",
                                                "label" => "Designation"
                                            ],
                                            [
                                                "type" => "text",
                                                "name" => "qualification",
                                                "label" => "Qualifications"
                                            ],
                                            [
                                                "type" => "email",
                                                "name" => "email",
                                                "label" => "Email"
                                            ],
                                            [
                                                "type" => "image",
                                                "name" => "image",
                                                "label" => "Dean Image"
                                            ],
                                            [
                                                "type" => "textarea",
                                                "name" => "message",
                                                "label" => "Dean Message (HTML allowed)"
                                            ]
                                        ]
                                    ],

                                    // ===== HEADING =====
                                    [
                                        "block_type" => "heading",
                                        "label" => "Heading",
                                        "fields" => [
                                            [
                                                "type" => "text",
                                                "name" => "text",
                                                "label" => "Heading Text"
                                            ]
                                        ]
                                    ],

                                    // ===== PARAGRAPH =====
                                    [
                                        "block_type" => "paragraph",
                                        "label" => "Paragraph",
                                        "fields" => [
                                            [
                                                "type" => "textarea",
                                                "name" => "content",
                                                "label" => "Paragraph Content (HTML allowed)"
                                            ]
                                        ]
                                    ],

                                    // ===== TABLE =====
                                    [
                                        "block_type" => "table",
                                        "label" => "Table",
                                        "fields" => [
                                            [
                                                "type" => "textarea",
                                                "name" => "thead",
                                                "label" => "Table Header (comma separated)"
                                            ],
                                            [
                                                "type" => "repeatable",
                                                "name" => "tbody",
                                                "label" => "Table Rows",
                                                "fields" => [
                                                    [
                                                        "type" => "text",
                                                        "name" => "row",
                                                        "label" => "Row values (comma separated)"
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ],

                                    // ===== MANAGEMENT TEAM =====
                                    [
                                        "block_type" => "management_team_box",
                                        "label" => "Management Team",
                                        "fields" => [
                                            [
                                                "type" => "repeatable",
                                                "name" => "members",
                                                "label" => "Team Members",
                                                "fields" => [
                                                    [
                                                        "type" => "text",
                                                        "name" => "name",
                                                        "label" => "Name"
                                                    ],
                                                    [
                                                        "type" => "text",
                                                        "name" => "designation",
                                                        "label" => "Designation"
                                                    ],
                                                    [
                                                        "type" => "text",
                                                        "name" => "qualification",
                                                        "label" => "Qualification"
                                                    ],
                                                    [
                                                        "type" => "email",
                                                        "name" => "email",
                                                        "label" => "Email"
                                                    ],
                                                    [
                                                        "type" => "image",
                                                        "name" => "image",
                                                        "label" => "Profile Image"
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'view_file' => 'micro-pages.training_placement_cell',
                'status' => 1
            
            ]
        );




    }
}