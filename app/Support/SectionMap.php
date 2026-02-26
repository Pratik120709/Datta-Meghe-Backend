<?php

namespace App\Support;

class SectionMap
{
    public static function forSource(string $source): array
    {
        return match ($source) {

            // PageSectionsSeeder
            'page' => [
                'hero_section',
                'institute_info',
                // 'why_choose_us',
                // 'deans_message_section',
                // 'research_collaborations',
                // 'holistic_learning_Section',
                // 'student_gallery',
                // 'institute_announcements',
            ],

            // NonInstituteSectionSeeder
            'non' => [
                'home_steps_section',
                'home_BULLETIN_section',
                'home_ANNOUNCEMENTS_section',
                'outcome_section',
                'programs_section',
                'international_footprint',
                'recognitions_slider',
                'home_testimonial_section',
                'About_Excellence_Section',
                'about_VisionMission_Section',
                'about_SDGSection',
                'filterable_gallery_section',
                'about_OneHealth_section',
                'about_CoreValues_section',
                'research_highlights',
                'research_innovation',
                'about_Committees_Section',
                'AboutGrid_section',
                'functional_units',
                'iqac_button',
                'research_ecosystem',
                'the_edge',
                'research_sdg',
                'research_opportunities',
                'funded_projects'


            ],

            // MicroPagesSectionSeeder
            'mp' => [
                'training_placement_cell',
                'tab_menu',
            ],

            // Subpage Section
            'sub' => [
                'programs_subpage',
            ],

            default => [],
        };
    }
}