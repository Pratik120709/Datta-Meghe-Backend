<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\SectionMaster;
use App\Http\Controllers\Controller;

class ProgramApiController extends Controller
{
    public function show($slug)
    {
        // Program ka main page (Ayurveda, Medical etc.)
        $program = SectionMaster::where('slug', $slug)
            ->where('type', 'program')
            ->with(['tabs.programs'])
            ->firstOrFail();

        return response()->json([
            'slug' => $program->slug,
            'title' => $program->title,
            'tabs' => $program->tabs->map(function ($tab) {
                return [
                    'title' => $tab->title,
                    'programs' => $tab->programs->map(function ($prog) {
                        return [
                            'title' => $prog->title,
                            'duration' => $prog->duration,
                            'eligibility' => $prog->eligibility,
                            'apply_label' => $prog->apply_label,
                        ];
                    })
                ];
            })
        ]);
    }
}