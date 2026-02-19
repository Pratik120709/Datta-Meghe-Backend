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
        // SectionMaster::updateOrCreate(
        //     ['section_key' => 'key_officials_leader'],
        //     [
        //         'section_name' => 'Key Officials Leader',
        //         'form_schema' => json_encode([
        //             [
        //                 "group" => "leader",
        //                 "fields" => [
        //                     ["type"=>"image","name"=>"img","label"=>"Leader Photo"],
        //                     ["type"=>"text","name"=>"name","label"=>"Leader Name"],
        //                     ["type"=>"text","name"=>"designation","label"=>"Designation"],
        //                     ["type"=>"text","name"=>"department","label"=>"Department"],
        //                     ["type"=>"text","name"=>"email","label"=>"Email"]
        //                 ]
        //             ],
        //             [
        //                 "group" => "description",
        //                 "repeatable" => true,
        //                 "fields" => [
        //                     ["type"=>"textarea","name"=>"text","label"=>"Description Paragraph"]
        //                 ]
        //             ],
        //             [
        //                 "group" => "officials",
        //                 "repeatable" => true,
        //                 "fields" => [
        //                     ["type"=>"image","name"=>"img","label"=>"Photo"],
        //                     ["type"=>"text","name"=>"name","label"=>"Name"],
        //                     ["type"=>"text","name"=>"designation","label"=>"Designation"],
        //                     ["type"=>"text","name"=>"email","label"=>"Email"]
        //                 ]
        //             ]
        //         ]),
        //         'view_file' => 'micro-pages.key-officials-leader',
        //         'status' => 1
        //     ]
        // );

        // multi micro-pages
        // SectionMaster::updateOrCreate(
        //     ['section_key' => 'micro_content_section'],
        //     [
        //         'section_name' => 'micro – Content Flow (Excel Table)',
        //         'form_schema' => json_encode([

        //             [
        //                 "group" => "content_blocks",
        //                 "repeatable" => true,
        //                 "label" => "Content Blocks",
        //                 "fields" => [

        //                     // BLOCK TYPE
        //                     [
        //                         "type" => "select",
        //                         "name" => "type",
        //                         "label" => "Block Type",
        //                         "options" => [
        //                             "heading",
        //                             "paragraph",
        //                             "table_excel"
        //                         ]
        //                     ],

        //                     // HEADING
        //                     [
        //                         "type" => "text",
        //                         "name" => "heading_value",
        //                         "label" => "Heading Text",
        //                         "show_if" => [
        //                             "type" => "heading"
        //                         ]
        //                     ],

        //                     // PARAGRAPH
        //                     [
        //                         "type" => "textarea",
        //                         "name" => "paragraph_value",
        //                         "label" => "Paragraph Content (HTML allowed)",
        //                         "show_if" => [
        //                             "type" => "paragraph"
        //                         ]
        //                     ],

        //                      // img
        //                     [
        //                         "type" => "image",
        //                         "name" => "img",
        //                         "label" => "images",
        //                         "show_if" => [
        //                             "type" => "image"
        //                         ]
        //                     ],

        //                     // TABLE (EXCEL)
        //                     [
        //                         "type" => "file",
        //                         "name" => "excel_file",
        //                         "label" => "Upload Excel File (for Table)",
        //                         "accept" => ".xlsx,.xls",
        //                         "show_if" => [
        //                             "type" => "table_excel"
        //                         ]
        //                     ]
        //                 ]
        //             ]

        //         ]),
        //     'view_file' => 'micro-pages.micro-content',
        //         'status' => 1
        //     ]
        // );


        // Univarsal section
        SectionMaster::updateOrCreate(
            ['section_key' => 'training_placement_cell'],
            [
                'section_name' => 'Training & Placement Cell',
                'form_schema' => json_encode([
                    // =========================
                    // SECTIONS (REPEATABLE)
                    // =========================
                    [
                        "group" => "sections",
                        "repeatable" => true,
                        "fields" => [
                            // ================= CONTENT FLOW =================
                            [
                                "type" => "content_flow",
                                "name" => "content_flow",
                                "repeatable" => true,
                                "label" => "Content Blocks",

                                "blocks" => [

                                    // ================= DEAN SECTION =================
                                    [
                                        "block_type" => "dean_section",
                                        "label" => "Dean Section",
                                        "fields" => [

                                            [
                                                "type" => "group",
                                                "name" => "dean",
                                                "label" => "Dean Details",
                                                "fields" => [
                                                    ["type"=>"text","name"=>"name","label"=>"Dean Name"],
                                                    ["type"=>"text","name"=>"designation","label"=>"Designation"],
                                                    ["type"=>"text","name"=>"qualifications","label"=>"Qualifications"],
                                                    ["type"=>"email","name"=>"email","label"=>"Email"],
                                                    ["type"=>"image","name"=>"image","label"=>"Dean Image"],
                                                ]
                                            ],

                                            [
                                                "type" => "repeatable",
                                                "name" => "message",
                                                "label" => "Dean Message (Paragraphs)",
                                                "fields" => [
                                                    [
                                                        "type" => "textarea",
                                                        "name" => "value",
                                                        "label" => "Message Content (HTML allowed)"
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ],

                                    // ================= HEADING =================
                                    [
                                        "block_type" => "heading",
                                        "label" => "Heading",
                                        "fields" => [
                                            [
                                                "type" => "text",
                                                "name" => "value",
                                                "label" => "Heading Text"
                                            ]
                                        ]
                                    ],

                                    // ================= PARAGRAPH =================
                                    [
                                        "block_type" => "paragraph",
                                        "label" => "Paragraph",
                                        "fields" => [
                                            [
                                                "type" => "textarea",
                                                "name" => "value",
                                                "label" => "Paragraph Content (HTML allowed)"
                                            ]
                                        ]
                                    ],

                                    // ================= TABLE =================
                                    [
                                        "block_type" => "table",
                                        "label" => "Table",
                                        "fields" => [
                                            [
                                                "type" => "repeatable",
                                                "name" => "thead",
                                                "label" => "Upload table Excel File",
                                                "fields" => [
                                                    // ["type"=>"text","name"=>"value","label"=>"Header Column"],
                                                    ["type"=>"image","name"=>"excel-file","label"=>"Excel File"]
                                                ]
                                            ],
                                            // [
                                            //     "type" => "repeatable",
                                            //     "name" => "tbody",
                                            //     "label" => "Table Rows",
                                            //     "fields" => [
                                            //         [
                                            //             "type" => "repeatable",
                                            //             "name" => "row",
                                            //             "label" => "Row Columns",
                                            //             "fields" => [
                                            //                 ["type"=>"text","name"=>"value","label"=>"Cell Value"]
                                            //             ]
                                            //         ]
                                            //     ]
                                            // ]
                                        ]
                                    ],

                                    // ================= MANAGEMENT TEAM =================
                                    [
                                        "block_type" => "management_team_box",
                                        "label" => "Management Team",
                                        "fields" => [
                                            [
                                                "type" => "repeatable",
                                                "name" => "value",
                                                "label" => "Team Members",
                                                "fields" => [
                                                    ["type"=>"text","name"=>"name","label"=>"Name"],
                                                    ["type"=>"text","name"=>"designation","label"=>"Designation"],
                                                    ["type"=>"text","name"=>"qualification","label"=>"Qualification"],
                                                    ["type"=>"email","name"=>"email","label"=>"Email"],
                                                    ["type"=>"image","name"=>"image","label"=>"Profile Image"]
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


        // Tab menu
        SectionMaster::updateOrCreate(
            ['section_key' => 'tab_menu'],
            [
                'section_name' => 'Top Tab Menu',
                'form_schema' => json_encode([
                    [
                        "group" => "tabs",
                        "repeatable" => true,
                        "fields" => [

                            // TAB TITLE
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Tab Title"
                            ],

                            // TAB TYPE
                            [
                                "type" => "select",
                                "name" => "type",
                                "label" => "Tab Type",
                                "options" => ["page", "dropdown", "pdf"]
                            ],

                            // PAGE SELECT (ONLY IF TYPE = page)
                            [
                                "type" => "page_select",
                                "name" => "page_id",
                                "label" => "Select Page",
                                "show_if" => [
                                    "type" => "page"
                                ]
                            ],

                            // PDF UPLOAD (ONLY IF TYPE = pdf)
                            [
                                "type" => "file",
                                "name" => "pdf",
                                "label" => "Upload PDF",
                                "show_if" => [
                                    "type" => "pdf"
                                ]
                            ]
                        ]
                    ]
                ]),
                'view_file' => 'micro-pages.tab_menu',
                'status' => 1
            ]
        );
    }
}