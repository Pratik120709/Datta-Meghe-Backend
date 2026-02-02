<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    public function index()
    {
        return Menu::orderBy('sort_order')->get();
    }








public function header()
{
    $menus = Menu::with('page')
        ->where('bar_type', 'Header')
        ->orderBy('sort_order')
        ->get();

    $response = [];
    $parentBuckets = [];

    foreach ($menus as $menu) {

        /** ================= NORMAL MENU ================= */
        if (is_null($menu->parent_menu)) {
            $response[] = [
                'id' => $menu->id,
                'type' => 'normal',
                'title' => $menu->title,
                'slug' => $menu->custom_url
                    ?? ($menu->page?->slug ? '/'.$menu->page->slug : '#'),
                'position' => $menu->position, // ✅ ADDED
            ];
            continue;
        }

        /** ================= PARENT MENU ================= */
        $parentKey = $menu->parent_menu;

        if (!isset($parentBuckets[$parentKey])) {
            $parentBuckets[$parentKey] = [
                'id' => $parentKey,
                'type' => 'parent_menu',
                'title' => ucfirst($parentKey),
                'position' => $menu->position, // ✅ ADDED
                'children' => [],
                'direct_items' => []
            ];
        }

        /** ================= campus_type = NONE ================= */
        if (empty($menu->campus_type) || $menu->campus_type === 'NONE') {

            $parentBuckets[$parentKey]['direct_items'][] = [
                'id' => $menu->page?->slug,
                'title' => $menu->title,
                'slug' => $menu->custom_url
                    ?? ($menu->page?->slug ? '/'.$menu->page->slug : '#'),
                'image' => $menu->image
                    ? asset('storage/'.$menu->image)
                    : null,
                'description' => $menu->description ?? '',
            ];
            continue;
        }

        /** ================= MAIN / OFF ================= */
        $campusLabel = $menu->campus_type === 'MAIN'
            ? 'Main Campus - Wardha'
            : 'Off Campus - Nagpur';

        if (!isset($parentBuckets[$parentKey]['children'][$campusLabel])) {
            $parentBuckets[$parentKey]['children'][$campusLabel] = [
                'campus' => $campusLabel,
                'items' => []
            ];
        }

        $parentBuckets[$parentKey]['children'][$campusLabel]['items'][] = [
            'id' => $menu->page?->slug,
            'title' => $menu->title,
            'slug' => $menu->custom_url
                ?? ($menu->page?->slug ? '/'.$menu->page->slug : '#'),
            'image' => $menu->image
                ? asset('storage/'.$menu->image)
                : null,
            'description' => $menu->description ?? '',
        ];
    }

    /** ================= FINAL SHAPING ================= */
    foreach ($parentBuckets as $parent) {

        $parent['children'] = array_values($parent['children']);

        if (!empty($parent['direct_items'])) {
            array_unshift($parent['children'], [
                'campus' => null,
                'items' => $parent['direct_items']
            ]);
        }

        unset($parent['direct_items']);

        $response[] = $parent;
    }

    return response()->json([
        'menu' => $response
    ]);
}




 






    public function footer()
    {
        $menus = Menu::where('bar_type', 'Footer')
            ->orderBy('sort_order')
            ->get()
            ->groupBy(['position', 'parent_group', 'column_position']);

        return response()->json([
            'success' => true,
            'data' => $menus
        ]);
    }
}