<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SectionMaster;

class SectionsMasterSeeder extends Seeder
{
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
                        "group" => "more_paragraphs",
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
                    "group" => "cta",
                    "fields" => [
                        ["type"=>"text","name"=>"cta_label","label"=>"CTA Button Label"],
                        ["type"=>"text","name"=>"cta_url","label"=>"CTA Button URL"]
                    ]
                ]
                ]),
                'view_file' => 'sections.deans-message',
                'status' => 1
            ]
        );

    }
}