<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SectionMaster;
use Illuminate\Http\Request;

class ProgramApiController extends Controller
{
    public function show($slug)
    {
        $program = SectionMaster::with([
                'tabs.programs:id,tab_id,title,duration,eligibility,apply_label'
            ])
            ->where('slug', $slug)
            ->where('type', 'program')
            ->first();

        if (!$program) {
            return response()->json([
                'status' => false,
                'message' => 'Program not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'slug'  => $program->slug,
                'title' => $program->title,
                'tabs'  => $program->tabs->map(function ($tab) {
                    return [
                        'title' => $tab->title,
                        'programs' => $tab->programs->map(function ($prog) {
                            return [
                                'title'        => $prog->title,
                                'duration'     => $prog->duration,
                                'eligibility'  => $prog->eligibility,
                                'apply_label'  => $prog->apply_label,
                            ];
                        })
                    ];
                })
            ]
        ], 200);
    }
}