<?php

namespace Database\Seeders\SectionMaster;

use App\Models\SectionMaster;
use Illuminate\Database\Seeder;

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
                'section_key' => 'home_steps_section',
            ],
            [
                'section_name' => 'Home Info Section',
                'form_schema' => json_encode([

                    [
                        'group' => 'header',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'heading',
                                'label' => 'Main Heading',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'image',
                                'label' => 'Background Image',
                            ],
                        ],
                    ],

                    [
                        'group' => 'counters',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'value',
                                'label' => 'Counter Value (e.g. 270+)',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Counter Label (e.g. Acres)',
                            ],
                        ],
                    ],

                    [
                        'group' => 'paragraphs',
                        'repeatable' => true,
                        'fields' => [
                            ['type' => 'textarea', 'name' => 'text', 'label' => 'Intro Paragraph'],
                        ],
                    ],

                ]),
                'view_file' => 'sections.home_steps',
                'status' => 1,

            ]
        );

        // home_BULLETIN_section
        SectionMaster::updateOrCreate(
            ['section_key' => 'home_BULLETIN_section'],
            [
                'section_name' => 'Home Bulletin Section',
                'form_schema' => json_encode([

                    // ================= HEADER =================
                    [
                        'group' => 'header',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title (Example: THE BULLETIN)',
                            ],
                        ],
                    ],
                ]),
            ]
        );

        // home_ANNOUNCEMENTS_section
        SectionMaster::updateOrCreate(
            ['section_key' => 'home_ANNOUNCEMENTS_section'],
            [
                'section_name' => 'Home ANNOUNCEMENTS Section',
                'form_schema' => json_encode([

                    // ================= HEADER =================
                    [
                        'group' => 'header',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title (Example: THE ANNOUNCEMENTS)',
                            ],
                        ],
                    ],
                ]),
            ]
        );

        // outcome_section
        SectionMaster::updateOrCreate(
            ['section_key' => 'outcome_section'],
            [
                'section_name' => 'Outcome Based Education Section',
                'form_schema' => json_encode([

                    // ================= SLIDER =================
                    [
                        'group' => 'slider',
                        'repeatable' => true,
                        'fields' => [

                            [
                                'type' => 'select',
                                'name' => 'type',
                                'label' => 'Slide Type',
                                'options' => ['image', 'icons'],
                            ],

                            // -------- IMAGE SLIDE --------
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Slide Title',
                            ],

                            [
                                'type' => 'image',
                                'name' => 'image',
                                'label' => 'Slide Image',
                            ],

                            // -------- ICON SLIDE TEXT --------
                            [
                                'type' => 'color',
                                'name' => 'bg_color',
                                'label' => 'Card Background Color',
                            ],

                            // -------- ICONS (NESTED) --------
                            [
                                'type' => 'group',
                                'name' => 'icons',
                                'label' => 'Icons',
                                'repeatable' => true,
                                'fields' => [
                                    [
                                        'type' => 'image',
                                        'name' => 'image',
                                        'label' => 'Icon Image',
                                    ],
                                ],
                            ],
                        ],
                    ],

                    // ================= VIDEO =================
                    [
                        'group' => 'video',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'image',
                                'name' => 'thumbnail',
                                'label' => 'Video Thumbnail',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'youtube_id',
                                'label' => 'YouTube Video ID',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.outcome-section',
                'status' => 1,
            ]
        );

        // international_footprint
        SectionMaster::updateOrCreate(
            ['section_key' => 'international_footprint'],
            [
                'section_name' => 'International Footprint Section',
                'form_schema' => json_encode([
                    [
                        'group' => 'tabs',
                        'repeatable' => true,
                        'fields' => [

                            [
                                'type' => 'text',
                                'name' => 'id',
                                'label' => 'Tab ID (tab1, tab2)',
                            ],

                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Tab Title',
                            ],

                            [
                                'type' => 'image',
                                'name' => 'image',
                                'label' => 'Tab Image',
                                'optional' => true,
                            ],
                            [
                                'type' => 'color',
                                'name' => 'bg_color',
                                'label' => 'Card Background Color',
                            ],

                            // ✅ POINTS (NESTED)
                            [
                                'type' => 'group',
                                'name' => 'points',
                                'label' => 'Points',
                                'repeatable' => true,
                                'fields' => [
                                    [
                                        'type' => 'textarea',
                                        'name' => 'text',
                                        'label' => 'Point Text',
                                    ],
                                ],
                            ],

                            [
                                'type' => 'textarea',
                                'name' => 'description',
                                'label' => 'Tab Description',
                                'optional' => true,
                            ],

                            // ✅ LOGOS (NESTED)
                            [
                                'type' => 'group',
                                'name' => 'logos',
                                'label' => 'Logos',
                                'repeatable' => true,
                                'fields' => [
                                    [
                                        'type' => 'image',
                                        'name' => 'logo',
                                        'label' => 'Logo Image',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ]),
                'view_file' => 'sections.international-footprint',
                'status' => 1,
            ]
        );

        // Research & Innovation
        SectionMaster::updateOrCreate(
            ['section_key' => 'research_innovation'],
            [
                'section_name' => 'Research & Innovation Section',
                'form_schema' => json_encode([

                    // ================= HEADER =================
                    [
                        'group' => 'header',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'heading',
                                'label' => 'Section Heading',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'image',
                                'label' => 'Section Image',
                            ],
                        ],
                    ],

                    // ================= STATS =================
                    [
                        'group' => 'stats',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'image',
                                'name' => 'icon',
                                'label' => 'Stat Icon',
                            ],
                            // [
                            //     "type"  => "text",
                            //     "name"  => "alt",
                            //     "label" => "Icon Alt Text"
                            // ],
                            [
                                'type' => 'text',
                                'name' => 'value',
                                'label' => 'Stat Value (e.g. 17500+)',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Stat Label',
                            ],
                        ],
                    ],

                    // ================= BUTTON =================
                    [
                        'group' => 'button',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Button Label',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'link',
                                'label' => 'Button Link URL',
                            ],
                        ],
                    ],
                ]),

                'view_file' => 'sections.research-innovation',
                'status' => 1,
            ]
        );

        // home_testimonial_section
        SectionMaster::updateOrCreate(
            ['section_key' => 'home_testimonial_section'],
            [
                'section_name' => 'Home Testimonial Section',
                'form_schema' => json_encode([

                    // ================= HEADER =================
                    [
                        'group' => 'header',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title (Example: TESTIMONIALS)',
                            ],
                        ],
                    ],

                    // ================= TABS =================
                    [
                        'group' => 'tabs',
                        'repeatable' => true,
                        'fields' => [

                            [
                                'type' => 'text',
                                'name' => 'tab_name',
                                'label' => 'Tab Name (Example: Students, Parents, Alumni)',
                            ],

                            // ================= TESTIMONIALS (NESTED) =================
                            [
                                'type' => 'group',
                                'name' => 'testimonials',
                                'label' => 'Testimonials',
                                'repeatable' => true,
                                'fields' => [

                                    [
                                        'type' => 'text',
                                        'name' => 'name',
                                        'label' => 'Person Name',
                                    ],
                                    [
                                        'type' => 'text',
                                        'name' => 'designation',
                                        'label' => 'Designation / Course Details',
                                    ],
                                    [
                                        'type' => 'text',
                                        'name' => 'extra',
                                        'label' => 'Extra Information (Optional)',
                                        'optional' => true,
                                    ],
                                    [
                                        'type' => 'text',
                                        'name' => 'videoId',
                                        'label' => 'YouTube Video ID',
                                    ],
                                    [
                                        'type' => 'image',
                                        'name' => 'thumbnail',
                                        'label' => 'Video Thumbnail',
                                    ],

                                ],
                            ],

                        ],
                    ],

                ]),
                'view_file' => 'sections.home-testimonial',
                'status' => 1,
            ]
        );

        // ---------- ProgramsSubpages ----------------
        SectionMaster::updateOrCreate(
            ['section_key' => 'programs_subpage'],
            [
                'section_name' => 'Programs Sub Page',
                'form_schema' => json_encode([

                    // -------- Tabs --------
                    [
                        'group' => 'tabs',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'tab_id',
                                'label' => 'Tab ID',
                                'placeholder' => 'ug / pg / diploma',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'tab_label',
                                'label' => 'Tab Label',
                                'placeholder' => 'UG Program',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'icon',
                                'label' => 'Icon Name',
                                'placeholder' => 'graduation-cap',
                            ],
                        ],
                    ],

                    // -------- Programs --------
                    [
                        'group' => 'programs',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'select',
                                'name' => 'tab_id',
                                'label' => 'Linked Tab',
                                'options_from' => 'tabs.tab_id',
                            ],
                            [
                                'type' => 'select',
                                'name' => 'category',
                                'label' => 'Program Category',
                                'options' => [
                                    'undergraduate',
                                    'postgraduate',
                                    'diploma',
                                    'certificate',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Program Title',
                                'placeholder' => 'MBBS',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'college_name',
                                'label' => 'College Name',
                                'placeholder' => 'Jawaharlal Nehru Medical College',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'eligibility',
                                'label' => 'Eligibility NEET Qualified',
                                'placeholder' => 'NEET Qualified',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'duration',
                                'label' => '4.5 Years + Internship',
                                'placeholder' => '4.5 Years + Internship',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'description',
                                'label' => 'Description',
                            ],
                        ],
                    ],

                    // -------- Settings --------
                    [
                        'group' => 'settings',
                        'repeatable' => false,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'apply_label',
                                'label' => 'Apply Button Label',
                                'default' => 'Apply Now',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'popup_title',
                                'label' => 'Popup Title',
                                'default' => 'Apply for Program',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'nopaperform_id',
                                'label' => 'NoPaperForm ID',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'search_placeholder',
                                'label' => 'Search Placeholder',
                                'default' => 'Search programs...',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.programs-subpage',
                'status' => 1,
            ]
        );

        // Programs
        SectionMaster::updateOrCreate(
            ['section_key' => 'programs_section'],
            [
                'section_name' => 'PROGRAMS',
                'form_schema' => json_encode([
                    [
                        'group' => 'header',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'heading',
                                'label' => 'Section Heading',
                            ],
                        ],
                    ],

                    [
                        'group' => 'programs',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Program Title',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'image',
                                'label' => 'Program Image',
                            ],
                            // [
                            //     'type' => 'text',
                            //     'name' => 'url',
                            //     'label' => 'Program Detail Page URL',
                            // ],
                            [
                                'type' => 'select',
                                'name' => 'page_slug',
                                'label' => 'Program Detail Page',
                                'source' => 'subpages',
                            ],

                        ],
                    ],
                ]),
                'view_file' => 'sections.programs',
                'status' => 1,
            ]
        );

        // Recognitions_slider
        SectionMaster::updateOrCreate(
            ['section_key' => 'recognitions_slider'],
            [
                'section_name' => 'Accreditations & Recognitions Slider',
                'form_schema' => json_encode([

                    [
                        'group' => 'slides',
                        'repeatable' => true,
                        'fields' => [

                            // ================= TYPE =================
                            [
                                'type' => 'select',
                                'name' => 'type',
                                'label' => 'Slide Type',
                                'options' => [
                                    'stats' => 'Stats (NAAC + NIRF + THE)',
                                    'image' => 'Image Slide',
                                    'grid' => 'Logo Grid',
                                ],
                            ],

                            // ================= LAYOUT / VARIANT =================
                            [
                                'type' => 'text',
                                'name' => 'layout',
                                'label' => 'Layout (For Stats)',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'variant',
                                'label' => 'Variant (For Image/Grid)',
                            ],

                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Grid Title (International/National)',
                                'optional' => true,
                            ],

                            [
                                'type' => 'number',
                                'name' => 'columns',
                                'label' => 'Grid Columns',
                                'optional' => true,
                            ],

                            // ================= STATS DATA =================
                            [
                                'type' => 'group',
                                'name' => 'data',
                                'label' => 'Slide Data',
                                'fields' => [

                                    // -------- NAAC --------
                                    [
                                        'type' => 'group',
                                        'name' => 'naac',
                                        'label' => 'NAAC Block',
                                        'fields' => [
                                            ['type' => 'image', 'name' => 'logo', 'label' => 'NAAC Logo'],
                                            ['type' => 'text', 'name' => 'grade', 'label' => 'Grade'],
                                            ['type' => 'text', 'name' => 'cgpa', 'label' => 'CGPA'],
                                            ['type' => 'textarea', 'name' => 'description', 'label' => 'Description'],
                                        ],
                                    ],

                                    // -------- NIRF --------
                                    [
                                        'type' => 'group',
                                        'name' => 'nirf',
                                        'label' => 'NIRF Block',
                                        'fields' => [
                                            ['type' => 'image', 'name' => 'logo', 'label' => 'NIRF Logo'],

                                            [
                                                'type' => 'group',
                                                'name' => 'rankings',
                                                'label' => 'Rankings',
                                                'repeatable' => true,
                                                'fields' => [
                                                    ['type' => 'text', 'name' => 'num', 'label' => 'Rank Number'],
                                                    ['type' => 'text', 'name' => 'suffix', 'label' => 'Suffix (TH)'],
                                                    ['type' => 'text', 'name' => 'label', 'label' => 'Label'],
                                                ],
                                            ],
                                        ],
                                    ],

                                    // -------- THE --------
                                    [
                                        'type' => 'group',
                                        'name' => 'the',
                                        'label' => 'THE Ranking',
                                        'fields' => [
                                            ['type' => 'text', 'name' => 'rank', 'label' => 'Rank Range'],
                                            ['type' => 'text', 'name' => 'title', 'label' => 'Title'],
                                        ],
                                    ],

                                    // -------- IMAGE SLIDE --------
                                    [
                                        'type' => 'group',
                                        'name' => 'image_data',
                                        'label' => 'Image Slide',
                                        'fields' => [
                                            ['type' => 'image', 'name' => 'desktop', 'label' => 'Desktop Image'],
                                            ['type' => 'image', 'name' => 'mobile', 'label' => 'Mobile Image'],
                                        ],
                                    ],

                                    // -------- GRID DATA --------
                                    [
                                        'type' => 'group',
                                        'name' => 'grid_items',
                                        'label' => 'Grid Items',
                                        'repeatable' => true,
                                        'fields' => [
                                            ['type' => 'text', 'name' => 'name', 'label' => 'Logo Name'],
                                            ['type' => 'image', 'name' => 'src', 'label' => 'Logo Image'],
                                        ],
                                    ],
                                ],
                            ],

                        ],
                    ],

                ]),
                'view_file' => 'sections.recognitions-slider',
                'status' => 1,
            ]
        );

        // --------- About us page section ---------

        // About us Excellence
        SectionMaster::updateOrCreate(
            ['section_key' => 'About_Excellence_Section'],
            [
                'section_name' => 'About Excellence Section',
                'form_schema' => json_encode([
                    [
                        'group' => 'main',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Main Title',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'intro',
                                'label' => 'Intro Description',
                            ],
                        ],
                    ],
                    [
                        'group' => 'highlight',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Highlight Title',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'subtitle',
                                'label' => 'Highlight Subtitle',
                            ],
                        ],
                    ],
                    [
                        'group' => 'pillars',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Pillar Title',
                            ],
                            [
                                'type' => 'color',
                                'name' => 'color',
                                'label' => 'Title Color',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'desc',
                                'label' => 'Pillar Description',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.about-excellence',
                'status' => 1,
            ]
        );

        // about Vision Mission Section
        SectionMaster::updateOrCreate(
            [
                'section_key' => 'about_VisionMission_Section',
            ],
            [
                'section_name' => 'Vision & Mission Section',
                'form_schema' => json_encode([
                    [
                        'group' => 'vision',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Vision Title',
                            ],
                        ],
                    ],
                    [
                        'group' => 'vision_points',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'textarea',
                                'name' => 'value',
                                'label' => 'Vision Point',
                            ],
                        ],
                    ],
                    [
                        'group' => 'mission',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Mission Title',
                            ],
                        ],
                    ],
                    [
                        'group' => 'mission_points',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'textarea',
                                'name' => 'value',
                                'label' => 'Mission Point',
                            ],
                        ],
                    ],
                ]),
                'view_file' => 'sections.vision-mission',
                'status' => 1,
            ]

        );

        // --------- About SDG Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'about_SDGSection'],
            [
                'section_name' => 'About SDG Section',
                'form_schema' => json_encode([

                    // ================= HEADER =================
                    [
                        'group' => 'header',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'heading',
                                'label' => 'Section Heading',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'sdg_wheel_image',
                                'label' => 'SDG Wheel Image',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'sdg_logo',
                                'label' => 'SDG Logo',
                            ],
                        ],
                    ],

                    // ================= SDG CARDS =================
                    [
                        'group' => 'sdg_cards',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'SDG Title (Example: SDG 3)',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'subtitle',
                                'label' => 'Subtitle',
                            ],
                            [
                                'type' => 'color',
                                'name' => 'color',
                                'label' => 'Card Color',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'rank',
                                'label' => 'Ranking Description',
                            ],
                        ],
                    ],

                    // ================= FOOTER LEFT =================
                    [
                        'group' => 'footer_left',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'score',
                                'label' => 'Score (Example: 401-600)',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'text',
                                'label' => 'Footer Description',
                            ],
                        ],
                    ],

                    // ================= RATING BOXES =================
                    [
                        'group' => 'rating_boxes',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'number',
                                'label' => 'SDG Number',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'value',
                                'label' => 'Score Value',
                            ],
                            [
                                'type' => 'color',
                                'name' => 'color',
                                'label' => 'Background Color',
                            ],
                        ],
                    ],

                    // ================= FOOTER NOTE =================
                    [
                        'group' => 'footer_note',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'footer_note',
                                'label' => 'Footer Note',
                            ],
                        ],
                    ],

                    // ================= VIEW MORE =================
                    [
                        'group' => 'view_more',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'view_more_label',
                                'label' => 'Button Label',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'view_more_link',
                                'label' => 'Button URL',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.about-sdg',
                'status' => 1,
            ]
        );

        // --------- Filterable Gallery Section ---------
        // SectionMaster::updateOrCreate(
        //     ['section_key' => 'filterable_gallery_section'],
        //     [
        //         'section_name' => 'Filterable Gallery Section',
        //         'form_schema' => json_encode([

        //             // ================= BASIC =================
        //             [
        //                 'group' => 'basic',
        //                 'fields' => [
        //                     [
        //                         'type' => 'text',
        //                         'name' => 'title',
        //                         'label' => 'Section Title',
        //                     ],
        //                 ],
        //             ],

        //             // ================= TABS ORDER =================
        //             [
        //                 'group' => 'tabs_order',
        //                 'repeatable' => true,
        //                 'fields' => [
        //                     [
        //                         'type' => 'text',
        //                         'name' => 'tab_key',
        //                         'label' => 'Tab Key (campus / research / university)',
        //                     ],
        //                 ],
        //             ],

        //             // ================= TABS LABELS =================
        //             [
        //                 'group' => 'tabs_labels',
        //                 'repeatable' => true,
        //                 'fields' => [
        //                     [
        //                         'type' => 'text',
        //                         'name' => 'tab_key',
        //                         'label' => 'Tab Key',
        //                     ],
        //                     [
        //                         'type' => 'text',
        //                         'name' => 'tab_label',
        //                         'label' => 'Tab Label',
        //                     ],
        //                 ],
        //             ],

        //             // ================= TAB IMAGES =================
        //             [
        //                 'group' => 'images',
        //                 'repeatable' => true,
        //                 'fields' => [
        //                     [
        //                         'type' => 'text',
        //                         'name' => 'tab_key',
        //                         'label' => 'Tab Key (campus / research / university)',
        //                     ],
        //                     [
        //                         'type' => 'image',
        //                         'name' => 'images',
        //                         'label' => 'Gallery Images',
        //                         'multiple' => true,
        //                     ],
        //                 ],
        //             ],

        //         ]),
        //         'view_file' => 'sections.about-gallery',
        //         'status' => 1,
        //     ]
        // );

        // --------- About Gallery Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'filterable_gallery_section'],
            [
                'section_name' => 'Filterable Gallery Section',
                'form_schema' => json_encode([

                    // ================= BASIC =================
                    [
                        "group" => "layout",
                        "fields" => [
                            [
                                "type" => "select",
                                "name" => "layout_type",
                                "label" => "Select Gallery Layout",
                                "options" => ["Tab", "Compus"]
                            ]
                        ]
                    ],
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title',
                            ],
                        ],
                    ],

                    // ================= TABS =================
                    [
                        'group' => 'tabs',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'tab_key',
                                'label' => 'Tab Key (example: campus)',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'tab_label',
                                'label' => 'Tab Label (example: Campus Life)',
                            ],

                            // Images for this Tab
                            [
                                'type' => 'group',
                                'name' => 'images',
                                'label' => 'Tab Images',
                                'repeatable' => true,
                                'fields' => [
                                    [
                                        'type' => 'image',
                                        'name' => 'image',
                                        'label' => 'Gallery Image',
                                    ],
                                    [
                                        'type' => 'text',
                                        'name' => 'text',
                                        'label' => 'Image Title',
                                    ],
                                ],
                            ],

                            [
                                'type' => 'text',
                                'name' => 'url',
                                'label' => 'View More button Url',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.filterable_gallery',
                'status' => 1,
            ]
        );

        // --------- About Core Values Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'about_CoreValues_section'],
            [
                'section_name' => 'About Core Values Section',
                'form_schema' => json_encode([

                    // ================= BASIC =================
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title',
                            ],
                        ],
                    ],

                    // ================= CORE VALUES =================
                    [
                        'group' => 'values',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'number',
                                'label' => 'Value Number (1, 2, 3...)',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'img',
                                'label' => 'Icon / Image',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Value Title',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'description',
                                'label' => 'Value Description',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'image',
                                'label' => 'Image Key (purpose / compassion / innovation etc.)',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.about-core-values',
                'status' => 1,
            ]
        );

        // --------- About One Health Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'about_OneHealth_section'],
            [
                'section_name' => 'About One Health Section',
                'form_schema' => json_encode([

                    // ================= BASIC =================
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title',
                            ],
                        ],
                    ],

                    // ================= LEGEND =================
                    [
                        'group' => 'legend',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'color',
                                'name' => 'bg_color',
                                'label' => 'Color Class (bg-green-600 etc.)',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Legend Label',
                            ],
                        ],
                    ],

                    // ================= ROW LABELS =================
                    [
                        'group' => 'rows',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'row_label',
                                'label' => 'Row Label (Engineering, Management etc.)',
                            ],
                        ],
                    ],

                    // ================= COLUMN LABELS =================
                    [
                        'group' => 'columns',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'column_label',
                                'label' => 'Column Label (Core Medicine etc.)',
                            ],
                        ],
                    ],

                    // ================= GRID =================
                    [
                        'group' => 'grid',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'number',
                                'name' => 'row_index',
                                'label' => 'Row Index (0,1,2...)',
                            ],
                            [
                                'type' => 'number',
                                'name' => 'col_index',
                                'label' => 'Column Index (0,1,2...)',
                            ],
                            [
                                'type' => 'color',
                                'name' => 'bg2_color',
                                'label' => 'Cell Color Class (bg-[#39B54A])',
                                'nullable' => true,
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.about-one-health',
                'status' => 1,
            ]
        );

        // --------- Research Highlights Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'research_highlights'],
            [
                'section_name' => 'Research Highlights Section',
                'form_schema' => json_encode([

                    // ================= BASIC =================
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'heading',
                                'label' => 'Section Heading',
                            ],
                        ],
                    ],

                    // ================= DESKTOP COLUMNS =================
                    [
                        'group' => 'desktop_columns',
                        'repeatable' => true,
                        'fields' => [

                            // Column Icon
                            [
                                'type' => 'image',
                                'name' => 'icon',
                                'label' => 'Column Icon',
                            ],

                            // Column Items
                            [
                                'type' => 'group',
                                'name' => 'items',
                                'label' => 'Highlights Items',
                                'repeatable' => true,
                                'fields' => [
                                    [
                                        'type' => 'text',
                                        'name' => 'label',
                                        'label' => 'Value (17,500+)',
                                    ],
                                    [
                                        'type' => 'text',
                                        'name' => 'text',
                                        'label' => 'Description Text',
                                    ],
                                ],
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.research-highlights',
                'status' => 1,
            ]
        );

        // --------- About Committees Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'about_Committees_Section'],
            [
                'section_name' => 'About Committees Section',
                'form_schema' => json_encode([

                    // ================= BASIC =================
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'inclusiveTitle',
                                'label' => 'Inclusive Title',
                            ],
                        ],
                    ],

                    // ================= COMMITTEES =================
                    [
                        'group' => 'committees',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'name',
                                'label' => 'Committee Name',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'link',
                                'label' => 'Committee Link',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'icon',
                                'label' => 'Icon (e.g., Users)',
                            ],
                        ],
                    ],

                    // ================= INCLUSIVE FACILITIES =================
                    [
                        'group' => 'inclusiveFacilities',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'name',
                                'label' => 'Facility Name',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'link',
                                'label' => 'Facility Link',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'icon',
                                'label' => 'Icon (e.g., Accessibility)',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.about-committees',
                'status' => 1,
            ]
        );

        // -----About grid section
        SectionMaster::updateOrCreate(
            ['section_key' => 'AboutGrid_section'],
            [
                'section_name' => 'About Grid Section',
                'form_schema' => json_encode([

                    // ================= GRID ITEMS =================
                    [
                        'group' => 'gridItems',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Grid Title',
                            ],
                            [
                                'type' => 'image',
                                'name' => 'image',
                                'label' => 'Grid Image',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'url',
                                'label' => 'Grid URL',
                            ],
                        ],
                    ],

                    // ================= CTA TEXT =================
                    [
                        'group' => 'cta',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'ctaText',
                                'label' => 'CTA Text',
                            ],
                        ],
                    ],

                    // ================= CTA BUTTONS =================
                    [
                        'group' => 'ctaButtons',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Button Label',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'url',
                                'label' => 'Button URL',
                            ],
                        ],
                    ],

                    // ================= BOTTOM BUTTONS =================
                    [
                        'group' => 'bottomButtons',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Bottom Button Label',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'url',
                                'label' => 'Bottom Button URL',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.about-grid',
                'status' => 1,
            ]
        );

        // IQAC page Section
        // --------- Functional Units Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'functional_units'],
            [
                'section_name' => 'Functional Units Section',
                'form_schema' => json_encode([

                    // ================= HEADING =================
                    [
                        'group' => 'heading',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'highlight',
                                'label' => 'Highlight Text',
                            ],
                            [
                                'type' => 'textarea',
                                'name' => 'description',
                                'label' => 'Description',
                            ],
                        ],
                    ],

                    // ================= INITIATIVE LABEL =================
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'initiative_label',
                                'label' => 'Initiative Label',
                            ],
                        ],
                    ],

                    // ================= UNITS =================
                    [
                        'group' => 'units',
                        'repeatable' => true,
                        'fields' => [

                            [
                                'type' => 'text',
                                'name' => 'number',
                                'label' => 'Unit Number',
                            ],
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Unit Title',
                            ],
                            [
                                'type' => 'color',
                                'name' => 'color',
                                'label' => 'Text color',
                            ],

                            // Editor Points
                            [
                                'type' => 'editor',
                                'name' => 'desc',
                                'label' => 'Editor Points',
                                'repeatable' => true,
                                'fields' => [
                                    [
                                        'type' => 'textarea',
                                        'name' => 'point',
                                        'label' => 'Point',
                                    ],
                                ],
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.functional-units',
                'status' => 1,
            ]
        );

        // --------- IQAC Button Section ---------
        SectionMaster::updateOrCreate(
            ['section_key' => 'iqac_button'],
            [
                'section_name' => 'IQAC Button Section',
                'form_schema' => json_encode([

                    // ================= TITLE =================
                    [
                        'group' => 'basic',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Section Title',
                            ],
                        ],
                    ],

                    // ================= MAIN BUTTONS =================
                    [
                        'group' => 'buttons',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Button Label',
                            ],
                            [
                                'type' => 'select',
                                'name' => 'type',
                                'label' => 'Button Type',
                                'options' => [
                                    'route' => 'Route',
                                    'pdf' => 'PDF',
                                    'external' => 'External URL',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'name' => 'link',
                                'label' => 'Button Link',
                            ],
                        ],
                    ],

                    // ================= ANNUAL REPORTS =================
                    [
                        'group' => 'annual_reports',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'Annual Reports Title',
                            ],
                        ],
                    ],
                    [
                        'group' => 'annual_reports_items',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'Report Label',
                            ],
                            [
                                'type' => 'select',
                                'name' => 'type',
                                'label' => 'Report Type',
                                'options' => [
                                    'route' => 'Route',
                                    'external' => 'External URL',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'name' => 'link',
                                'label' => 'Report Link',
                            ],
                        ],
                    ],

                    // ================= CIQA =================
                    [
                        'group' => 'ciqa',
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'title',
                                'label' => 'CIQA Title',
                            ],
                        ],
                    ],
                    [
                        'group' => 'ciqa_items',
                        'repeatable' => true,
                        'fields' => [
                            [
                                'type' => 'text',
                                'name' => 'label',
                                'label' => 'CIQA Label',
                            ],
                            [
                                'type' => 'select',
                                'name' => 'type',
                                'label' => 'CIQA Type',
                                'options' => [
                                    'route' => 'Route',
                                    'external' => 'External URL',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'name' => 'link',
                                'label' => 'CIQA Link',
                            ],
                        ],
                    ],

                ]),
                'view_file' => 'sections.iqac-button',
                'status' => 1,
            ]
        );


      

       // --------- Research Ecosystem Section ---------
SectionMaster::updateOrCreate(
    ['section_key' => 'research_ecosystem'],
    [
        'section_name' => 'Research Ecosystem Section',
        'form_schema' => json_encode([

            // ================= BASIC CONTENT =================
            [
                'group' => 'basic',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'heading',
                        'label' => 'Main Heading',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'subheading',
                        'label' => 'Sub Heading',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'description_title',
                        'label' => 'Description Title',
                    ],
                    [
                        'type' => 'textarea',
                        'name' => 'description',
                        'label' => 'Description',
                    ],
                    [
                        'type' => 'image',
                        'name' => 'image',
                        'label' => 'Section Image',
                    ],
                ],
            ],

            // ================= RESEARCH POINTS =================
            [
                'group' => 'points',
                'repeatable' => true,
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'point',
                        'label' => 'Research Point',
                    ],
                ],
            ],

        ]),
        'view_file' => 'sections.research-ecosystem',
        'status' => 1,
    ]
);
// --------- The Edge Section ---------
SectionMaster::updateOrCreate(
    ['section_key' => 'the_edge'],
    [
        'section_name' => 'The Edge Section',
        'form_schema' => json_encode([

            // ================= BASIC CONTENT =================
            [
                'group' => 'basic',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'heading',
                        'label' => 'Main Heading',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'subheading',
                        'label' => 'Sub Heading',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'tagline',
                        'label' => 'Tagline',
                    ],
                ],
            ],

            // ================= CARDS =================
            [
                'group' => 'cards',
                'repeatable' => true,
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'title',
                        'label' => 'Card Title',
                    ],
                    [
                        'type' => 'textarea',
                        'name' => 'description',
                        'label' => 'Card Description',
                    ],
                    [
                        'type' => 'image',
                        'name' => 'image',
                        'label' => 'Card Image',
                    ],
                ],
            ],

        ]),
        'view_file' => 'sections.the-edge',
        'status' => 1,
    ]
);

// --------- SDG Research Section ---------
SectionMaster::updateOrCreate(
    ['section_key' => 'research_sdg'],
    [
        'section_name' => 'SDG Research Section',
        'form_schema' => json_encode([

            // ===== BASIC =====
            [
                'group' => 'basic',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'heading',
                        'label' => 'Heading',
                    ],
                    [
                        'type' => 'image',
                        'name' => 'image',
                        'label' => 'Section Image',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'cta_label',
                        'label' => 'CTA Label',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'cta_url',
                        'label' => 'CTA URL',
                    ],
                ],
            ],

            // ===== TITLE LINES (Repeatable) =====
            [
                'group' => 'title_lines',
                'repeatable' => true,
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'line',
                        'label' => 'Title Line',
                    ],
                ],
            ],

        ]),
        'view_file' => 'sections.sdg-research',
        'status' => 1,
    ]
);
// --------- Research Opportunities Section ---------
SectionMaster::updateOrCreate(
    ['section_key' => 'research_opportunities'],
    [
        'section_name' => 'Research Opportunities Section',
        'form_schema' => json_encode([

            // ===== BASIC =====
            [
                'group' => 'basic',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'heading',
                        'label' => 'Heading',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'subheading',
                        'label' => 'Subheading',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'contact_email',
                        'label' => 'Contact Email',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'cta_name',
                        'label' => 'CTA name',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'cta_url',
                        'label' => 'CTA URL',
                    ],
                ],
            ],

            // ===== TABS =====
            [
                'group' => 'tabs',
                'repeatable' => true,
                'fields' => [
                    // [
                    //     'type' => 'text',
                    //     'name' => 'key',
                    //     'label' => 'Tab Key',
                    // ],
                    [
                        'type' => 'text',
                        'name' => 'label',
                        'label' => 'Tab Heading',
                    ], 
                    [
                                "type" => "editor", 
                                "name" => "desc",
                                "label" => "Card Description"
                            ],
                    [
                        'type' => 'image',
                        'name' => 'image',
                        'label' => 'Tab Image',
                    ],
                    
                ],
            ],

            // ===== TAB ITEMS =====
            // [
            //     'group' => 'tab_items',
            //     'repeatable' => true,
            //     'fields' => [
            //         [
            //             'type' => 'text',
            //             'name' => 'tab_key',
            //             'label' => 'Parent Tab Key',
            //         ],
            //         [
            //             'type' => 'text',
            //             'name' => 'item',
            //             'label' => 'Item',
            //         ],
            //     ],
            // ],

        ]),
        'view_file' => 'sections.research-opportunities',
        'status' => 1,
    ]
);

// --------- Funded Projects Section ---------
SectionMaster::updateOrCreate(
    ['section_key' => 'funded_projects'],
    [
        'section_name' => 'Funded Research Projects Section',
        'form_schema' => json_encode([

            // ===== BASIC =====
            [
                'group' => 'basic',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'heading',
                        'label' => 'Heading',
                    ],
                    [
                        'type' => 'textarea',
                        'name' => 'description',
                        'label' => 'Description',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'thematic',
                        'label' => 'Thematic Text',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'projectline',
                        'label' => 'Project Headline',
                    ],
                ],
            ],

            // ===== PROJECTS =====
            [
                'group' => 'projects',
                'repeatable' => true,
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'amount',
                        'label' => 'Amount',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'label',
                        'label' => 'Amount Label (Lakhs, Cr, etc.)',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'title',
                        'label' => 'Project Title',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'subtitle',
                        'label' => 'Project Subtitle',
                    ],
                    [
                        'type' => 'image',
                        'name' => 'icon',
                        'label' => 'Project Icon',
                    ],
                      [
                                "type" => "color",
                                "name" => "bg_color",
                                "label" => "Theam Color"
                            ]
                ],
            ],

        ]),
        'view_file' => 'sections.funded-projects',
        'status' => 1,
    ]
);



    }
}