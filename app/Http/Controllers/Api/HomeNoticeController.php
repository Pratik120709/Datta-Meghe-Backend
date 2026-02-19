<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnnouncementsBulletin;

class HomeNoticeController extends Controller
{
    public function index()
    {
        $itemsPerPage = 4;

        /** ================= BULLETINS ================= */
        $bulletins = AnnouncementsBulletin::with(['category', 'page'])
            ->where('page_type', 'bulletins')
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return optional($item->category)->name ?? 'Others';
            });

        $bulletinTabs = $bulletins->keys()->values();

        $bulletinContent = [];
        foreach ($bulletins as $categoryName => $items) {
            $bulletinContent[$categoryName] = $items
                ->take($itemsPerPage)
                ->map(function ($item) {
                    return [
                        'title'   => $item->title,
                        'date'    => optional($item->date)->format('jS F Y'),
                        'college' => optional($item->page)->page_title,
                        'url'     => $item->pdf ? asset('storage/' . $item->pdf) : null,
                    ];
                })
                ->values();
        }

        /** ================= ANNOUNCEMENTS ================= */
        $announcements = AnnouncementsBulletin::with(['category', 'page'])
            ->where('page_type', 'announcements')
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return optional($item->category)->name ?? 'Others';
            });

        $announcementCategories = $announcements->keys()->values();

        $announcementContent = [];
        foreach ($announcements as $categoryName => $items) {
            $announcementContent[$categoryName] = $items
                ->take($itemsPerPage)
                ->map(function ($item) {
                    return [
                        'title'   => $item->title,
                        'date'    => optional($item->date)->format('jS F Y'),
                        'college' => optional($item->page)->page_title,
                        'url'     => $item->pdf ? asset('storage/' . $item->pdf) : null,
                    ];
                })
                ->values();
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