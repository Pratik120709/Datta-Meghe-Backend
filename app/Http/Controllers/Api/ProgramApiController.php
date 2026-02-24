<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;

class ProgramApiController extends Controller
{
    public function getPrograms($slug)
    {
        // 1️⃣ Find Page by slug
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->first();

        if (!$page) {
            return response()->json([
                'status' => false,
                'message' => 'Page not found'
            ], 404);
        }

        // 2️⃣ Get programs_section
        $section = PageSection::where('page_id', $page->id)
            ->where('section_key', 'programs_section')
            ->where('status', 1)
            ->first();

        if (!$section) {
            return response()->json([
                'status' => false,
                'message' => 'Programs section not found'
            ], 404);
        }

        // 3️⃣ Return structured JSON
        return response()->json([
            'status' => true,
            'page_slug' => $slug,
            'tabs' => $section->section_content['tabs'] ?? [],
            'programs' => $section->section_content['programs'] ?? [],
            'settings' => $section->section_content['settings'] ?? [],
        ]);
    }
}