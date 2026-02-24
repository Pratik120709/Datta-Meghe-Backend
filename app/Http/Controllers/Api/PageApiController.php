<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MicroPage;
use App\Models\Page;
use App\Models\PageSection;
use OpenApi\Annotations as OA;

// use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Pages",
 *     description="Page related APIs"
 * )
 */
class PageApiController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/page/{slug}",
     *     summary="Get page data by slug",
     *     tags={"Pages"},
     *
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         required=true,
     *         description="Page slug",
     *
     *         @OA\Schema(type="string", example="home")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Page data fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="slug", type="string"),
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(
     *                 property="meta",
     *                 type="object",
     *                 @OA\Property(property="title", type="string"),
     *                 @OA\Property(property="keywords", type="string"),
     *                 @OA\Property(property="description", type="string")
     *             ),
     *             @OA\Property(
     *                 property="sections",
     *                 type="array",
     *
     *                 @OA\Items(type="object")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Page not found"
     *     )
     * )
     */
    private function normalizeStorageUrls(&$data)
    {
        if (is_array($data)) {
            foreach ($data as &$value) {
                $this->normalizeStorageUrls($value);
            }

            return;
        }

        if (! is_string($data)) {
            return;
        }

        // already full URL or external link
        if (
            str_starts_with($data, 'http://') ||
            str_starts_with($data, 'https://') ||
            str_starts_with($data, 'data:')
        ) {
            return;
        }

        // image extensions only
        if (preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $data)) {
            $data = asset('storage/'.ltrim($data, '/'));
        }
    }

    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        // $sections = PageSection::where('page_id', $page->id)
        //     ->where('status', 1)
        //     ->orderBy('sort_order')
        //     ->get()
        //     ->map(function ($section) {

        //         $data = $section->section_content;

        //         // ===== DYNAMIC IMAGE URL FIX =====
        //         if (is_array($data)) {
        //             array_walk_recursive($data, function (&$value, $key) {
        //                 if ($key === 'image' && ! empty($value)) {
        //
        //                     if (! str_starts_with($value, 'http')) {
        //                         $value = asset('storage/'.$value);
        //                     }
        //                 }
        //             });
        //         }

        //         // ===== MICRO PAGE LOGIC =====
        //         if (! empty($data['cta'][0]['has_micro_page'])) {
        //             $microPage = MicroPage::where('page_section_id', $section->ps_id)
        //                 ->where('status', 1)
        //                 ->first();

        //             if ($microPage) {
        //                 $data['cta'][0]['micro_slug'] = $microPage->slug;
        //             }
        //         }

        //         return [
        //             'page_section_id' => $section->ps_id,
        //             'section_id' => $section->section_key,
        //             'data' => $data,
        //         ];
        //     });

        $sections = PageSection::where('page_id', $page->id)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($section) {

                $data = $section->section_content ?? [];

                // MICRO PAGE LOGIC
                if (! empty($data['cta'][0]['has_micro_page'])) {
                    $microPage = MicroPage::where('page_section_id', $section->ps_id)
                        ->where('status', 1)
                        ->first();

                    if ($microPage) {
                        $data['cta'][0]['micro_slug'] = $microPage->slug;
                    }
                }

                // 🔥 NORMALIZE ALL IMAGE PATHS
                $this->normalizeStorageUrls($data);

                return [
                    'page_section_id' => $section->ps_id,
                    'section_id' => $section->section_key,
                    'data' => $data,
                ];
            });

        return response()->json([
            'slug' => $page->slug,
            'title' => $page->page_title,
            'meta' => [
                'title' => $page->meta_title,
                'keywords' => $page->meta_keywords,
                'description' => $page->meta_description,
            ],
            'sections' => $sections,
        ]);
    }
}