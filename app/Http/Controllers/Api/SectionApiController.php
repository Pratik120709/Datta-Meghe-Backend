<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\Request;

class SectionApiController extends Controller
{
    public function sectionData(Request $request)
    {
        // Validate page_id
        $request->validate([
            'page_id' => 'required|integer|exists:pages,id'
        ]);

        // Fetch sections by page_id with active status
        $sections = PageSection::where('page_id', $request->page_id)
                    ->where('status', 1)
                    ->orderBy('sort_order', 'asc')
                    ->get();

        return response()->json([
            'status' => true,
            'message' => 'Sections fetched successfully',
            'data' => $sections
        ], 200);
    }
}
