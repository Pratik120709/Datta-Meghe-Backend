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
                            ["type"=>"text","name"=>"tagline","label"=>"Tagline"],
                            ["type"=>"text","name"=>"highlight_color","label"=>"Highlight Color (Hex)"]
                        ]
                    ],
                    [
                        "group" => "intro_paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"text","label"=>"Intro Paragraph"]
                        ]
                    ],
                    [
                        "group" => "view_more_paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"text","label"=>"More Paragraph"]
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
                                "type" => "textarea",
                                "name" => "description",
                                "label" => "Card Description (points / text)"
                            ],
                            [
                                "type" => "select",
                                "name" => "theme",
                                "label" => "Card Theme",
                                "options" => ["light", "orange", "blue", "gray"]
                            ],
                            [
                                "type" => "text",
                                "name" => "badge_text",
                                "label" => "Badge / Highlight Text (optional)"
                            ],
                            [
                                "type" => "text",
                                "name" => "badge_image",
                                "label" => "Badge Image URL (optional)"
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
                    "repeatable" => true,
                    "fields" => [
                        ["type"=>"text","name"=>"value","label"=>"Designation Line"]
                    ]
                ],
                [
                    "group" => "paragraphs",
                    "repeatable" => true,
                    "fields" => [
                        ["type"=>"textarea","name"=>"value","label"=>"Paragraph Text"]
                    ]
                ],
                [
                        "group" => "view_more_paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"text","label"=>"More Paragraph"]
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
                                "type"  => "text",
                                "name"  => "url",
                                "label" => "Tab ID / Slug"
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
                    // LAYOUT SELECTION
                    // =========================
                    [
                        "group" => "layout",
                        "fields" => [
                            [
                                "type" => "select",
                                "name" => "layout",
                                "label" => "Select Layout Type",
                                "options" => ["layout_1", "layout_2", "layout_3"]
                            ]
                        ]
                    ],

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
                                "name" => "description",
                                "label" => "Left Side Content"
                            ],
                            [
                                "type" => "text",
                                "name" => "cta_text",
                                "label" => "CTA Button Text"
                            ],
                            [
                                "type" => "text",
                                "name"  => "url",
                                "label" => "CTA Button URL"
                            ]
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
                    [
                        "group" => "funded_projects",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "amount",
                                "label" => "Funding Amount"
                            ],
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Project Title"
                            ]
                        ]
                    ],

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
        //         'section_name' => 'Institute Announcements Section',
        //         'form_schema' => json_encode([

        //             // ======================
        //             // SECTION HEADER
        //             // ======================
        //             [
        //                 "group" => "header",
        //                 "fields" => [
        //                     [
        //                         "type" => "text",
        //                         "name" => "title",
        //                         "label" => "Section Title (e.g. Announcements)"
        //                     ]
        //                 ]
        //             ],

        //             // ======================
        //             // ANNOUNCEMENT CARDS
        //             // ======================
        //             [
        //                 "group" => "announcements",
        //                 "repeatable" => true,
        //                 "label" => "Announcement PDF Cards",
        //                 "fields" => [
        //                     [
        //                         "type" => "text",
        //                         "name" => "title",
        //                         "label" => "PDF Title"
        //                     ],
        //                     [
        //                         "type" => "file",
        //                         "name" => "pdf",
        //                         "label" => "Upload PDF",
        //                         "accept" => "application/pdf"
        //                     ],
        //                     [
        //                         "type" => "select",
        //                         "name" => "open_type",
        //                         "label" => "Open Type",
        //                         "options" => [
        //                             "direct",
        //                             "popup"
        //                         ]
        //                     ],
        //                     [
        //                         "type" => "text",
        //                         "name" => "popup_key",
        //                         "label" => "Popup Group Key (Only if Popup)",
        //                         "placeholder" => "Example: PG_MDMS"
        //                     ]
        //                 ]
        //             ],

        //             // ======================
        //             // POPUP GROUPS (MD / MS etc)
        //             // ======================
        //             [
        //                 "group" => "popup_groups",
        //                 "repeatable" => true,
        //                 "label" => "Popup PDF Groups",
        //                 "fields" => [
        //                     [
        //                         "type" => "text",
        //                         "name" => "popup_key",
        //                         "label" => "Popup Key (same as above)"
        //                     ],
        //                     [
        //                         "type" => "text",
        //                         "name" => "title",
        //                         "label" => "Popup Title (e.g. PG MD/MS)"
        //                     ],
        //                     [
        //                         "type" => "repeater",
        //                         "name" => "files",
        //                         "label" => "PDF Files inside Popup",
        //                         "fields" => [
        //                             [
        //                                 "type" => "text",
        //                                 "name" => "title",
        //                                 "label" => "PDF Title"
        //                             ],
        //                             [
        //                                 "type" => "file",
        //                                 "name" => "pdf",
        //                                 "label" => "Upload PDF",
        //                                 "accept" => "application/pdf"
        //                             ]
        //                         ]
        //                     ]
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
                'section_name' => 'Institute – Announcements',
                'form_schema' => json_encode([

                    // ===============================
                    // SECTION TITLE
                    // ===============================
                    [
                        "group" => "header",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Section Title (Announcements)"
                            ]
                        ]
                    ],

                    // ===============================
                    // MAIN ANNOUNCEMENT CARDS
                    // (PG Admissions, UG Admissions)
                    // ===============================
                    [
                        "group" => "cards",
                        "repeatable" => true,
                        "label" => "Announcement Cards",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Card Title (PG Admissions, UG Admissions etc)"
                            ],
                             [
                                "type" => "file",
                                "name" => "pdf",
                                "label" => "Upload PDF",
                                "accept" => "application/pdf"
                            ],
                            [
                                "type" => "text",
                                "name" => "popup_key",
                                "label" => "Popup Key",
                                "placeholder" => "Example: PG_MDMS"
                            ]
                        ]
                    ],

                    // ===============================
                    // POPUPS (PDF Groups)
                    // ===============================
                    [
                        "group" => "popups",
                        "repeatable" => true,
                        "label" => "Popup PDF Groups",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "popup_key",
                                "label" => "Popup Key (same as card)"
                            ],
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Popup Title (PG MD/MS)"
                            ],
                            [
                                "type" => "repeater",
                                "name" => "files",
                                "label" => "Popup PDFs",
                                "fields" => [
                                    [
                                        "type" => "text",
                                        "name" => "title",
                                        "label" => "PDF Button Title"
                                    ],
                                     [
                                "type" => "file",
                                "name" => "pdf",
                                "label" => "Upload PDF",
                                "accept" => "application/pdf"
                            ],
                                ]
                            ]
                        ]
                    ]

                ]),
                'view_file' => 'sections.institute_announcements',
                'status' => 1
            ]
        );


        
        // --------- About us page section ---------
        // About us Excellence
        SectionMaster::updateOrCreate(
            ['section_key'  => 'About_Excellence_Section'],
            [
            'section_name' => 'About Excellence Section',
            'form_schema'  => json_encode([
                [
                    "group" => "main",
                    "fields" => [
                        [
                            "type" => "text",
                            "name" => "title",
                            "label" => "Main Title"
                        ],
                        [
                            "type" => "textarea",
                            "name" => "intro",
                            "label" => "Intro Description"
                        ]
                    ]
                ],
                [
                    "group" => "highlight",
                    "fields" => [
                        [
                            "type" => "text",
                            "name" => "title",
                            "label" => "Highlight Title"
                        ],
                        [
                            "type" => "text",
                            "name" => "subtitle",
                            "label" => "Highlight Subtitle"
                        ]
                    ]
                ],
                [
                    "group" => "pillars",
                    "repeatable" => true,
                    "fields" => [
                        [
                            "type" => "text",
                            "name" => "title",
                            "label" => "Pillar Title"
                        ],
                        [
                            "type" => "color",
                            "name" => "color",
                            "label" => "Title Color"
                        ],
                        [
                            "type" => "textarea",
                            "name" => "desc",
                            "label" => "Pillar Description"
                        ]
                    ]
                ]

            ]),
            'view_file' => 'sections.about-excellence',
            'status' => 1
        ]
        );

        SectionMaster::updateOrCreate(
            [
                'section_key'  => 'about_VisionMission_Section',
            ],
            [
                'section_name' => 'Vision & Mission Section',
                'form_schema'  => json_encode([
                    [
                        "group" => "vision",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Vision Title"
                            ]
                        ]
                    ],
                    [
                        "group" => "vision_points",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "textarea",
                                "name" => "value",
                                "label" => "Vision Point"
                            ]
                        ]
                    ],
                    [
                        "group" => "mission",
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Mission Title"
                            ]
                        ]
                    ],
                    [
                        "group" => "mission_points",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "textarea",
                                "name" => "value",
                                "label" => "Mission Point"
                            ]
                        ]
                    ]
                ]),
                'view_file' => 'sections.vision-mission',
                'status' => 1
            ]

        );

        //  -----------Home page----------------
        // Home Info section
           SectionMaster::updateOrCreate(
                [
                    'section_key'  => 'home_steps_section',
                ],
                [
                    'section_name' => 'Home Info Section',
                    'form_schema' => json_encode([
                        
                        [
                            "group" => "header",
                            "fields" => [
                                [
                                    "type"  => "text",
                                    "name"  => "heading",
                                    "label" => "Main Heading"
                                ],
                                [
                                    "type"  => "image",
                                    "name"  => "background_image",
                                    "label" => "Background Image"
                                ]
                            ]
                        ],

                        [
                            "group" => "counters",
                            "repeatable" => true,
                            "fields" => [
                                [
                                    "type"  => "text",
                                    "name"  => "value",
                                    "label" => "Counter Value (e.g. 270+)"
                                ],
                                [
                                    "type"  => "text",
                                    "name"  => "label",
                                    "label" => "Counter Label (e.g. Acres)"
                                ]
                            ]
                        ],

                        [
                            "group" => "description",
                            "fields" => [
                                [
                                    "type"  => "textarea",
                                    "name"  => "description",
                                    "label" => "Short Description Text"
                                ]
                            ]
                        ]

                    ]),
                    'view_file' => 'sections.home_steps',
                    'status' => 1

                ]
            );

        //---------- ProgramsSubpages ----------------
        SectionMaster::updateOrCreate(
            ['section_key'  => 'programs_subpage'],
            
            [
            'section_name' => 'Programs Sub Page',
            'form_schema'  => json_encode([
                [
                    "group" => "tabs",
                    "repeatable" => true,
                    "fields" => [
                        ["type"=>"text","name"=>"id","label"=>"Tab ID"],
                        ["type"=>"text","name"=>"label","label"=>"Tab Label"],
                        ["type"=>"text","name"=>"icon","label"=>"Icon Name"]
                    ]
                ],
                [
                    "group" => "programs",
                    "repeatable" => true,
                    "fields" => [
                        [
                            "type"=>"select",
                            "name"=>"category",
                            "label"=>"Program Category",
                            "options"=>["undergraduate","postgraduate","diploma","certificate"]
                        ],
                        ["type"=>"text","name"=>"title","label"=>"Program Title"],
                        ["type"=>"text","name"=>"collegeName","label"=>"College Name"],
                        ["type"=>"text","name"=>"eligibility","label"=>"Eligibility"],
                        ["type"=>"text","name"=>"duration","label"=>"Duration"],
                        ["type"=>"textarea","name"=>"description","label"=>"Description"]
                    ]
                ],
                [
                    "group" => "settings",
                    "fields" => [
                        ["type"=>"text","name"=>"apply_label","label"=>"Apply Button Label"],
                        ["type"=>"text","name"=>"popup_title","label"=>"Popup Title"],
                        ["type"=>"text","name"=>"nopaperform_id","label"=>"NoPaperForm ID"],
                        ["type"=>"text","name"=>"search_placeholder","label"=>"Search Placeholder"]
                    ]
                ]
        
            ]),
            'view_file' => 'sections.programs-subpage',
            'status' => 1
            ]
        );

        // Programs
        SectionMaster::updateOrCreate(
            ['section_key'  => 'programs_section',],
            [
                'section_name' => 'PROGRAMS',
                'form_schema' => json_encode([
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
                    "group" => "programs",
                    "repeatable" => true,
                    "fields" => [
                        [
                            "type"  => "text",
                            "name"  => "title",
                            "label" => "Program Title"
                        ],
                        [
                            "type"  => "image",
                            "name"  => "image",
                            "label" => "Program Image"
                        ],
                        [
                            "type"  => "text",
                            "name"  => "url",
                            "label" => "Program Detail Page URL"
                        ]
                    ]
                ]
            ]),
             'view_file' => 'sections.programs',
                'status' => 1
            ]
        );

        //home_BULLETIN_section 
       SectionMaster::updateOrCreate(
            ['section_key' => 'home_BULLETIN_section'],
            [
                'section_name' => 'Home Bulletin Section',
                'form_schema' => json_encode([

                    // ================= HEADER =================
                    [
                        "group" => "header",
                        "repeatable" => false,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Section Title (Example: THE BULLETIN)"
                            ],
                            [
                                "type" => "number",
                                "name" => "items_per_page",
                                "label" => "Items Per Page"
                            ]
                        ]
                    ],

                    // ================= TABS =================
                    [
                        "group" => "tabs",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "name",
                                "label" => "Tab Name (Example: News, Events, Career)"
                            ]
                        ]
                    ],

                    // ================= CONTENT =================
                    [
                        "group" => "content",
                        "repeatable" => true,
                        "fields" => [
                            [
                                "type" => "text",
                                "name" => "title",
                                "label" => "Bulletin Title"
                            ],
                            [
                                "type" => "date",
                                "name" => "date",
                                "label" => "Date"
                            ],
                            [
                                "type" => "text",
                                "name" => "college",
                                "label" => "College Name"
                            ],
                            [
                                "type" => "file",
                                "name" => "file",
                                "label" => "PDF / Document Upload"
                            ]
                        ]
                    ]

                ])
            ]
        );




        // IMPORTANT ANNOUNCEMENTS


        
    }
}