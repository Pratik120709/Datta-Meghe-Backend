<?php

namespace Database\Seeders\SectionMaster;

use App\Models\SectionMaster;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // HERO SECTION
        SectionMaster::updateOrCreate(
            ['section_key' => 'hero_section'],
            [
                'section_name' => 'Hero Banner',
                'form_schema'  => json_encode([
                    [
                        "group" => "topbar",
                        "fields" => [
                            [
                                "type"    => "toggle",
                                "name"    => "enabled",
                                "label"   => "Enable Top Bar",
                                "default" => true
                            ],
                            ["type"=>"toggle","name"=>"enabled","label"=>"Enable Top Bar"],
                            ["type"=>"text","name"=>"admissions_text","label"=>"Admissions Text"],
                            ["type"=>"text","name"=>"primary_cta_text","label"=>"CTA Text"],
                            ["type"=>"text","name"=>"apply_now_url","label"=>"Apply URL"],
                            ["type"=>"text","name"=>"phone_label","label"=>"Phone Label"],
                            ["type"=>"text","name"=>"phone_number","label"=>"Phone Number"]
                        ]
                    ],
                    [
                        "group" => "slides",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"image","name"=>"img","label"=>"Banner Image"],
                            ["type"=>"text","name"=>"title","label"=>"Heading"],
                            ["type"=>"text","name"=>"highlight","label"=>"Highlight Heading"],
                            ["type"=>"textarea","name"=>"paragraph","label"=>"Sub Heading"],
                            ["type"=>"select","name"=>"textPosition","options"=>["left","center","right"]]
                        ]
                    ]
                ]),
                'view_file' => 'sections.hero',
                'status' => 1
            ]
        );

        // INSTITUTE INFO SECTION
        SectionMaster::updateOrCreate(
            ['section_key' => 'institute_info'],
            [
                'section_name' => 'Institute Info Section',
                'form_schema'  => json_encode([
                    [
                        "group" => "basic",
                        "fields" => [
                            ["type"=>"text","name"=>"title","label"=>"Title"],
                            ["type"=>"text","name"=>"subtitle","label"=>"Subtitle"],
                            ["type"=>"text","name"=>"tagline","label"=>"Tagline"],
                        ]
                    ],
                    [
                        "group" => "intro_paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"desc","label"=>"Intro Paragraph"]
                        ]
                    ],
                    [
                        "group" => "view_more_paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"desc","label"=>"More Paragraph"]
                        ]
                    ]
                ]),
                'view_file' => 'sections.institute-info',
                'status' => 1
            ]
        );

        // why choose us 
       SectionMaster::updateOrCreate(
            ['section_key' => 'why_choose_jnmc'],
            [
                'section_name' => 'Why Choose Section',
                'form_schema'  => json_encode([
                    [
                        "group" => "header",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "heading",
                                "label" => "Main Heading"
                            ]
                        ]
                    ],
                    [
                        "group" => "cards",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Card Title"
                            ],
                            [
                                "type" => "color",
                                "name" => "title_color",
                                "label" => "Title Color"
                            ],
                            [
                                "type" => "textarea",
                                "name" => "desc",
                                "label" => "Card Description"
                            ],
                            [
                                "type" => "color",
                                "name" => "desc_color",
                                "label" => "Description Color"
                            ],
                            [
                                "type" => "color",
                                "name" => "bg_color",
                                "label" => "Card Background Color"
                            ]
                        ]
                    ]
                ]),
                'view_file' => 'sections.why-choose',
                'status' => 1
            ]
        );

        // Dean Msg 
        SectionMaster::updateOrCreate(
            ['section_key'  => 'deans_message_section'],
            [
                'section_name' => "Dean's Message",
                'form_schema'  => json_encode([ 
                [
                    "group" => "main",
                    "fields" => [
                        ["type"=>"text","name"=>"heading","label"=>"Section Heading"],
                        ["type"=>"text","name"=>"dean_name","label"=>"Dean Name"],
                        ["type"=>"image","name"=>"img","label"=>"Dean Image URL"],
                        ["type"=>"text","name"=>"email","label"=>"Email Address"]
                    ]
                ],
                [
                    "group" => "designation_lines",
                    "fields" => [
                        ["type"=>"text","name"=>"value","label"=>"Designation Line"]
                    ]
                ],
                [
                    "group" => "paragraphs",
                    "repeatable" => true,
                    "fields" => [
                        ["type"=>"textarea","name"=>"desc","label"=>"Paragraph Text"]
                    ]
                ],
                [
                        "group" => "view_more_paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"desc","label"=>"More Paragraph"]
                        ]
                ],
                [
                    "group" => "cta",
                    "fields" => [
                        ["type"=>"text","name"=>"cta_label","label"=>"CTA Button Label"],
                        [
                            "type" => "checkbox",
                            "name" => "has_micro_page",
                            "label" => "Has Micro Page",
                            "default" => false
                        ]   
                    ]
                ]
                ]),
                'view_file' => 'sections.deans-message',
                'status' => 1
            ]
        );

        // DEPARTMENTS SECTION
        SectionMaster::updateOrCreate(
            ['section_key' => 'departments'],
            [
                'section_name' => 'Departments Section',
                'form_schema'  => json_encode([
                    [
                        "group" => "header",
                        "fields" => [
                            [
                                "type"  => "text",
                                "name"  => "heading",
                                "label" => "Section Heading"
                            ]
                        ]
                    ],
                    [
                        "group" => "departments",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type"  => "text",
                                "name"  => "title",
                                "label" => "Department Title"
                            ],
                            [
                                "type"  => "image",
                                "name"  => "image",
                                "label" => "Department Background Image"
                            ]
                        ]
                    ]
                ]),
                'view_file' => 'sections.departments',
                'status' => 1
            ]
        );

        // RESEARCH & COLLABORATIONS
        SectionMaster::updateOrCreate(
            ['section_key' => 'research_collaborations'],
            [
                'section_name' => 'Research and collaboration Section',
                'form_schema' => json_encode([
                    // =========================
                    // LEFT SIDE CONTENT
                    // =========================
                    [
                        "group" => "left_content",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "heading",
                                "label" => "Section Heading"
                            ],
                            [
                                "type" => "editor",
                                "name" => "desc",
                                "label" => "Left Side Content"
                            ],
                            [
                                "type" => "text",
                                "name" => "cta_text",
                                "label" => "CTA Button Text"
                            ],
                        ]
                    ],

                    // =========================
                    // RIGHT SIDE STATS / ICON CARDS
                    // =========================
                    [
                        "group" => "stats",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "image",
                                "name" => "icon",
                                "label" => "Icon"
                            ],
                            [
                                "type" => "text",
                                "name" => "value",
                                "label" => "Value (e.g. 400+)"
                            ],
                            [
                                "type" => "text",
                                "name" => "label",
                                "label" => "Label (e.g. Publications)"
                            ]
                        ]
                    ],

                    // =========================
                    // FUNDED PROJECTS (Layout 3)
                    // =========================
                    // [
                    //     "group" => "funded_projects",
                    //     "repeatable" => true,
                    //     "fields" => [
                    //         [
                    //             "type" => "text",
                    //             "name" => "amount",
                    //             "label" => "Funding Amount"
                    //         ],
                    //         [
                    //             "type" => "text",
                    //             "name" => "title",
                    //             "label" => "Project Title"
                    //         ]
                    //     ]
                    // ],

                    // =========================
                    // VIEW MORE / POPUP ACCORDION
                    // =========================
                    [
                        "group" => "popup_items",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Accordion Title"
                            ],
                            [
                                "type" => "editor",
                                "name" => "content",
                                "label" => "Accordion Content"
                            ]
                        ]
                    ]

                ]),
                'view_file' => 'sections.research_collaborations',
                'status' => 1

            ]
        );

        // HOLISTIC LEARNING
        SectionMaster::updateOrCreate(
            [
                'section_key'  => 'holistic_learning_Section',
            ],
            [
                'section_name' => 'Holistic Learning',
                'form_schema' => json_encode([
                    [
                        "group" => "layout",
                        "fields" => [
                            [
                                "type" => "select",
                                "name" => "layout_type",
                                "label" => "Select Slider Layout",
                                "options" => ["horizontal", "vertical"]
                            ]
                        ]
                    ],

                    [
                        "group" => "header",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Section Title"
                            ],
                            [
                                "type" => "text",
                                "name" => "subtitle",
                                "label" => "Section Subtitle"
                            ]
                        ]
                    ],

                    [
                        "group" => "dimensions",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Item Title"
                            ],
                            [
                                "type" => "textarea",
                                "name" => "desc",
                                "label" => "Item Description"
                            ],
                            [
                                "type" => "image",
                                "name" => "image",
                                "label" => "Item Image"
                            ]
                        ]
                    ],
                    [
                        "group" => "cta",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "label",
                                "label" => "Transcript Button Label"
                            ],
                             [
                                "type" => "text",
                                "name" => "cta_key",
                                "label" => "Page Key"
                            ],
                            [
                                "type" => "checkbox",
                                "name" => "has_micro_page",
                                "label" => "Has Micro Page",
                                "default" => false
                            ]
                        ]
                    ],


                ]),
                'view_file' => 'sections.holistic_learning',
                'status' => 1
            ]

        );

        // Student Gallery
        SectionMaster::updateOrCreate(
            ['section_key' => 'student_gallery'],
            [
                'section_name' => 'Student Gallery',
                'form_schema' => json_encode([
                    [
                        "group" => "header",
                        "fields" => [
                            [
                                "type"  => "text",
                                "name"  => "heading",
                                "label" => "Section Heading"
                            ],
                            [
                                "type"  => "editor",
                                "name"  => "intro_text",
                                "label" => "Intro Description"
                            ]
                        ]
                    ],
                    [
                        "group" => "gallery",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type"  => "image",
                                "name"  => "image",
                                "label" => "Gallery Image"
                            ],
                            [
                                "type"  => "text",
                                "name"  => "caption",
                                "label" => "Image Caption"
                            ]
                        ]
                    ]

                ]),

                'view_file' => 'sections.student_gallery',
                'status' => 1
            ]
        );

        // Institute Announcements
        // SectionMaster::updateOrCreate(
        //     ['section_key' => 'institute_announcements'],
        //     [
        //         'section_name' => 'Institute – Announcements',
        //         'form_schema' => json_encode([

        //             // ===============================
        //             // SECTION TITLE
        //             // ===============================
        //             [
        //                 "group" => "header",
        //                 "fields" => [
        //                     [
        //                         "type" => "text",
        //                         "name" => "title",
        //                         "label" => "Section Title (Announcements)"
        //                     ]
        //                 ]
        //             ],

        //             // ===============================
        //             // MAIN ANNOUNCEMENT CARDS
        //             // (PG Admissions, UG Admissions)
        //             // ===============================
        //             [
        //                 "group" => "cards",
        //                 "repeatable" => true,
        //                 "label" => "Announcement Cards",
        //                 "fields" => [
        //                     [
        //                         "type" => "text",
        //                         "name" => "title",
        //                         "label" => "Card Title (PG Admissions, UG Admissions etc)"
        //                     ],
        //                      [
        //                         "type" => "file",
        //                         "name" => "pdf",
        //                         "label" => "Upload PDF",
        //                         "accept" => "application/pdf"
        //                     ],
        //                 ]
        //             ],

        //             // ===============================
        //             // POPUPS (PDF Groups)
        //             // ===============================
        //             [
        //                 "group" => "popups",
        //                 "repeatable" => true,
        //                 "label" => "Popup PDF Groups",
        //                 "fields" => [
        //                     [
        //                         "type" => "text",
        //                         "name" => "title",
        //                         "label" => "Popup Title (PG MD/MS)"
        //                     ],
        //                     [
                               
        //                         "type" => "file",
        //                         "name" => "pdf",
        //                         "label" => "Upload PDF",
        //                         "accept" => "application/pdf"
        //                     ],
                               
        //                 ]
        //             ]

        //         ]),
        //         'view_file' => 'sections.institute_announcements',
        //         'status' => 1
        //     ]
        // );

      SectionMaster::updateOrCreate(
    ['section_key' => 'institute_announcements'],
    [
        'section_name' => 'Institute Announcements',
        'form_schema' => json_encode([
            [
                "group" => "header",
                "fields" => [
                    ["type" => "text", "name" => "heading", "label" => "Heading"]
                ]
            ],
            [
                "group" => "cards",
                "repeatable" => true,
                "fields" => [
                    ["type" => "text", "name" => "title", "label" => "Card Title"],

                    [
                        "type" => "select",
                        "name" => "action_type",
                        "label" => "Action Type",
                        "options" => [
                            "direct_pdf" => "Direct PDF",
                            "popup_pdf"  => "Popup PDFs"
                        ]
                    ],

                    // Direct PDF
                    [
                        "type" => "file",
                        "name" => "pdf",
                        "label" => "PDF File",
                        "show_if" => ["action_type" => "direct_pdf"]
                    ],

                    // Popup PDFs
                    [
                        "group" => "popup_pdfs",
                        "repeatable" => true,
                        "show_if" => ["action_type" => "popup_pdf"],
                        "fields" => [
                            ["type" => "text", "name" => "label", "label" => "PDF Title"],
                            ["type" => "file", "name" => "pdf", "label" => "PDF File"]
                        ]
                    ]
                ]
            ]
        ]),
        'view_file' => 'sections.institute-announcements',
        'status' => 1
    ]
);







       

      
    }
}