<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PageSectionController extends Controller
{
    /**
     * Get all active sections (ordered)
     */
    public function pageSection($pageId): JsonResponse
    {
        $sections = PageSection::where('status', 1)
            ->where('page_id', $pageId)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($section) {
                return [
                    'section_id' => $section->section_key,
                    'data'       => $section->section_content ?? []
                ];
            });

        return response()->json($sections);
    }

    /**
     * Get single section by section_key
     * Example: /api/sections/functional_units
     */
    public function show($key): JsonResponse
    {
        $section = PageSection::where('section_key', $key)
            ->where('status', 1)
            ->first();

        if (!$section) {
            return response()->json([
                'message' => 'Section not found'
            ], 404);
        }

        return response()->json([
            'section_id' => $section->section_key,
            'data'       => $section->section_content ?? []
        ]);
    }
}