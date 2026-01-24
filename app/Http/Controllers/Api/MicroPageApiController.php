<?php

namespace App\Http\Controllers\Api;

use App\Models\MicroPage;
use App\Models\PageSection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MicroPageApiController extends Controller
{
    

    public function index($pageSectionId, Request $request)
    {
        $pageSection = PageSection::findOrFail($pageSectionId);

        $query = MicroPage::where('page_section_id', $pageSectionId)
            ->where('status', 1);

        // 🔹 OPTIONAL: CTA specific page
        if ($request->filled('cta_key')) {
            $query->where('cta_key', $request->cta_key);
        }

        $microPages = $query
            ->orderBy('sort_order')
            ->get()
            ->map(function ($mp) {
                return [
                    'id'       => $mp->mp_id,
                    'cta_key'  => $mp->cta_key,   // ⭐ NULL allowed
                    'title'    => $mp->title,
                    'slug'     => $mp->slug,
                    'content'  => $mp->content,
                ];
            });

        return response()->json([
            'page_section_id' => (string) $pageSectionId,
            'section_key'     => $pageSection->section_key,
            'type'            => $microPages->count() > 1 ? 'multi' : 'single',
            'micro_pages'     => $microPages,
        ]);

        $sections[] = [
            'page_section_id' => $pageSection->ps_id, // IMPORTANT
            'section_id' => $pageSection->section_key,
            'data' => $pageSection->section_content,
        ];
    }


//     public function showBySlug($pageSlug, $microSlug)
// {
//     $microPage = MicroPage::where('slug', $microSlug)
//         ->where('status', 1)
//         ->whereHas('pageSection.page', function ($q) use ($pageSlug) {
//             $q->where('slug', $pageSlug);
//         })
//         ->firstOrFail();

//     return response()->json([
//         'title'   => $microPage->title,
//         'slug'    => $microPage->slug,
//         'content' => $microPage->content,
//     ]);
// }


public function showBySlug($pageSlug, $microSlug)
{
    $microPage = MicroPage::where('slug', $microSlug)
        ->where('status', 1)
        ->whereHas('pageSection.page', function ($q) use ($pageSlug) {
            $q->where('slug', $pageSlug);
        })
        ->with('pageSection')
        ->firstOrFail();

    return response()->json([
        'slug' => '/' . $pageSlug . '/' . $microPage->slug,

        'sections' => [
            [
                // 👇 THIS IS WHAT YOUR REACT NEEDS
                // 'section_id' => $microPage->pageSection->section_key,
                'section_id' => $microPage->pageSection->ps_id,


                'data' => [
                    [
                        // reuse same renderer logic
                        'content_flow' => $microPage->content['content_flow']
                            ?? $microPage->content
                    ]
                ]
            ]
        ]
    ]);
}



    
}