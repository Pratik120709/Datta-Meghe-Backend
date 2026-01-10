<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MicroPage;

class MicroPageApiController extends Controller
{
    public function index($pageSectionId)
    {
        $microPages = MicroPage::where('page_section_id', $pageSectionId)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($mp) {
                return [
                    'id'    => $mp->mp_id,
                    'title' => $mp->title,
                    'slug'  => $mp->slug,
                    'content' => $mp->content,
                ];
            });

        return response()->json([
            'page_section_id' => $pageSectionId,
            'micro_pages'     => $microPages,
        ]);
    }
}
