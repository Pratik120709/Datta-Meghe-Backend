<?php
 namespace App\Support;
 class SectionMap


// {
//     
//     public static function for(string $pageType): array
//     {
//         return match ($pageType) {
//             'institute' => [
//                 // PageSectionsSeeder ke section_key
//                 'hero_section',
//                 'institute_info',
//                 'why_choose_us',
//                 'deans_message_section',
//                 'research_collaborations',
//                 'holistic_learning_Section',
//                 'student_gallery',
//                 'institute_announcements',
                
//                // NonInstituteSectionSeeder ke section_key
//                 // 'home_steps_section',
//                 // 'home_BULLETIN_section',
//                 // 'About_Excellence_Section',
//                 // 'about_VisionMission_Section',
//             ],

//             'non-institute' => [
//                 'home_steps_section',
//                 'home_BULLETIN_section',
//                 'About_Excellence_Section',
//                 'about_VisionMission_Section',  
//             ],

//             default => [],
//         };
//     }
// }




{
    public static function forSource(string $source): array
    {
        return match ($source) {

            // PageSectionsSeeder
            'page' => [
                'hero_section',
                'institute_info',
                'why_choose_us',
                'deans_message_section',
                'research_collaborations',
                'holistic_learning_Section',
                'student_gallery',
                'institute_announcements',
            ],

            // NonInstituteSectionSeeder
            'non' => [
                'home_steps_section',
                'home_BULLETIN_section',
                'About_Excellence_Section',
                'about_VisionMission_Section',
            ],

            // MicroPagesSectionSeeder
            'mp' => [
              'training_placement_cell',
              'tab_menu',  
            ],

            default => [],
        };
    }
}