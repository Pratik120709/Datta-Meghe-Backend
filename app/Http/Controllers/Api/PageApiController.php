<?php

namespace App\Http\Controllers\Api;

use App\Models\Page;
use App\Models\MicroPage;
use App\Models\pagesection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageApiController extends Controller
{
    // public function show($slug)
    // {
    //     // 1. Page fetch
    //     $page = Page::where('slug', $slug)
    //         ->where('status', 1)
    //         ->firstOrFail();

    //     // 2. Page sections fetch
    //     $sections = pagesection::where('page_id', $page->id)
    //         ->where('status', 1)
    //         ->orderBy('sort_order')
    //         ->get()
    //         ->map(function ($section) {
    //             return [
    //                 'section_id' => $section->section_key,
    //                 'data'       => $section->section_content
    //             ];
    //         });

    //     // 3. Final response
    //     return response()->json([
    //         'slug' => $page->slug,
    //         'title' => $page->page_title,
    //         'meta' => [
    //             'title' => $page->meta_title,
    //             'keywords' => $page->meta_keywords,
    //             'description' => $page->meta_description,
    //         ],
    //         'sections' => $sections
    //     ]);
        
    //     $sections[] = [
    //     'section_id' => $section->section_key,
    //     'page_section_id' => $section->id, // ⭐ VERY IMPORTANT
    //     'data' => $section->content
    //     ];

    // }
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $sections = PageSection::where('page_id', $page->id)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($section) {
            $data = $section->section_content;

                if (!empty($data['cta'][0]['has_micro_page'])) {

                    $microPage = MicroPage::where('page_section_id', $section->ps_id)
                        ->where('status', 1)
                        ->first();

                    if ($microPage) {
                        $data['cta'][0]['micro_slug'] = $microPage->slug;
                    }
                }

                return [
                    'page_section_id' => $section->ps_id,
                    'section_id'      => $section->section_key,
                    'data'            => $data,
                ];
            });
            // ->map(function ($section) {
            //     return [
            //         'page_section_id' => $section->ps_id, 
            //         'section_id'      => $section->section_key,
            //         'data'            => $section->section_content,
            //     ];
            // });

        return response()->json([
            'slug'   => $page->slug,
            'title'  => $page->page_title,
            'meta'   => [
                'title'       => $page->meta_title,
                'keywords'    => $page->meta_keywords,
                'description' => $page->meta_description,
            ],
            'sections' => $sections,
        ]);
    }
}