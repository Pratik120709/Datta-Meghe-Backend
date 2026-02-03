<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnnouncementsBulletin;
use Illuminate\Http\Request;

class HomeNoticeController extends Controller
{
    public function index()
    {
        $itemsPerPage = 4;

        /** ================= BULLETINS ================= */
        $bulletins = AnnouncementsBulletin::where('page_type', 'bulletins')
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy('category');

        $bulletinTabs = $bulletins->keys()->values();

        $bulletinContent = [];
        foreach ($bulletins as $category => $items) {
            $bulletinContent[$category] = $items->take($itemsPerPage)->map(function ($item) {
                return [
                    'title'   => $item->title,
                    'date'    => $item->date->format('jS F Y'),
                    'college' => optional($item->page)->page_title,
                    'url'     => $item->pdf ? asset('storage/' . $item->pdf) : null,
                ];
            })->values();
        }

        /** ================= ANNOUNCEMENTS ================= */
        $announcements = AnnouncementsBulletin::where('page_type', 'announcements')
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy('category');

        $announcementCategories = $announcements->keys()->values();

        $announcementContent = [];
        foreach ($announcements as $category => $items) {
            $announcementContent[$category] = $items->take($itemsPerPage)->map(function ($item) {
                return [
                    'title' => $item->title,
                    'date'    => $item->date->format('jS F Y'),
                    'college' => optional($item->page)->page_title,
                    'url'   => $item->pdf ? asset('storage/' . $item->pdf) : null,
                ];
            })->values();
        }

        /** ================= FINAL RESPONSE ================= */
        return response()->json([
            [
                'section_id' => 'home_BULLETIN_section',
                'data' => [
                    'title'          => 'THE BULLETIN',
                    'tabs'           => $bulletinTabs,
                    'items_per_page' => $itemsPerPage,
                    'content'        => $bulletinContent,
                ],
            ],
            [
                'section_id' => 'home_ANNOUNCEMENTS_section',
                'data' => [
                    'title'          => 'IMPORTANT ANNOUNCEMENTS',
                    'items_per_page' => $itemsPerPage,
                    'categories'     => $announcementCategories,
                    'announcements'  => $announcementContent,
                ],
            ],
        ]);
    }
}