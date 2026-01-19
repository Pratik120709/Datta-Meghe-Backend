<?php

namespace App\Http\Controllers\Api;

use App\Models\MicroPage;
use App\Models\PageSection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MicroPageApiController extends Controller
{
    // public function index($pageSectionId)
    // {
    //     // 👉 page section fetch karo
    //     $pageSection = PageSection::findOrFail($pageSectionId);

    //     // 👉 micro pages
    //     $microPages = MicroPage::where('page_section_id', $pageSectionId)
    //         ->where('status', 1)
    //         ->orderBy('sort_order')
    //         ->get()
    //         ->map(function ($mp) {
    //             return [
    //                 'id'      => $mp->mp_id,
    //                 'title'   => $mp->title,
    //                 'slug'    => $mp->slug,
    //                 'content' => $mp->content,
    //             ];
    //         });

    //     return response()->json([
    //         'page_section_id' => (string) $pageSectionId,
    //         'section_key'     => $pageSection->section_key, // ✅ YAHI ADD KIYA
    //         'micro_pages'     => $microPages,
    //     ]);
    // }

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


        
    }

    
}