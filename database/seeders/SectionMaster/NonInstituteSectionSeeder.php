<?php

namespace Database\Seeders\SectionMaster;

use App\Models\SectionMaster;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class NonInstituteSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
                        "group" => "paragraphs",
                        "repeatable" => true,
                        "fields" => [
                            ["type"=>"textarea","name"=>"text","label"=>"Intro Paragraph"]
                        ]
                    ],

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

        // about Vision Mission Section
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
    }
}