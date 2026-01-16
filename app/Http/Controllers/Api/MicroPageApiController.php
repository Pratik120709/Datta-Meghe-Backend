<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MicroPage;
use App\Models\PageSection;

class MicroPageApiController extends Controller
{
    public function index($pageSectionId)
    {
        // 👉 page section fetch karo
        $pageSection = PageSection::findOrFail($pageSectionId);

        // 👉 micro pages
        $microPages = MicroPage::where('page_section_id', $pageSectionId)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($mp) {
                return [
                    'id'      => $mp->mp_id,
                    'title'   => $mp->title,
                    'slug'    => $mp->slug,
                    'content' => $mp->content,
                ];
            });

        return response()->json([
            'page_section_id' => (string) $pageSectionId,
            'section_key'     => $pageSection->section_key, // ✅ YAHI ADD KIYA
            'micro_pages'     => $microPages,
        ]);
    }
}