<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;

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
            ->orderBy('sort_order', 'asc') // 🔥 MAIN ORDER
            ->get();

        $response = [];
        $parentBuckets = [];

        foreach ($menus as $menu) {

            /** ================= NORMAL MENU (NO PARENT) ================= */
            if (empty($menu->parent_menu)) {

                $response[] = [
                    'id' => $menu->id,
                    'type' => 'normal',
                    'title' => $menu->title,
                    'slug' => $menu->custom_url
                        ?? ($menu->page?->slug ? '/' . $menu->page->slug : '#'),
                    'position' => $menu->position,
                    'sort_order' => $menu->sort_order,
                    'image' => $menu->image
                        ? asset('storage/' . $menu->image)
                        : null,
                ];

                continue;
            }

            /** ================= PARENT MENU ================= */
            $parentKey = $menu->parent_menu;

            if (!isset($parentBuckets[$parentKey])) {
                $parentBuckets[$parentKey] = [
                    'id' => $parentKey,
                    'type' => 'parent_menu',
                    'title' => ucfirst(str_replace('_', ' ', $parentKey)),
                    'position' => $menu->position,
                    'sort_order' => $menu->sort_order,
                    'children' => [],
                    'direct_items' => [],
                ];
            }

            /** ================= NO CAMPUS (DIRECT ITEMS) ================= */
            if (empty($menu->campus_type) || strtoupper($menu->campus_type) === 'NONE') {

                $parentBuckets[$parentKey]['direct_items'][] = [
                    'id' => $menu->id,
                    'title' => $menu->title,
                    'slug' => $menu->custom_url
                        ?? ($menu->page?->slug ? '/' . $menu->page->slug : '#'),
                    'sort_order' => $menu->sort_order,
                    'image' => $menu->image
                        ? asset('storage/' . $menu->image)
                        : null,
                    'description' => $menu->description ?? '',
                ];

                continue;
            }

            /** ================= CAMPUS BASED ITEMS ================= */
            $campusLabel = strtoupper($menu->campus_type) === 'MAIN'
                ? 'Main Campus - Wardha'
                : 'Off Campus - Nagpur';

            if (!isset($parentBuckets[$parentKey]['children'][$campusLabel])) {
                $parentBuckets[$parentKey]['children'][$campusLabel] = [
                    'campus' => $campusLabel,
                    'items' => [],
                ];
            }

            $parentBuckets[$parentKey]['children'][$campusLabel]['items'][] = [
                'id' => $menu->id,
                'title' => $menu->title,
                'slug' => $menu->custom_url
                    ?? ($menu->page?->slug ? '/' . $menu->page->slug : '#'),
                'sort_order' => $menu->sort_order,
                'image' => $menu->image
                    ? asset('storage/' . $menu->image)
                    : null,
                'description' => $menu->description ?? '',
            ];
        }

        /** ================= SORT CHILD ITEMS ================= */
        foreach ($parentBuckets as &$parent) {

            // Sort direct items
            usort($parent['direct_items'], fn ($a, $b) =>
                $a['sort_order'] <=> $b['sort_order']
            );

            // Sort campus items
            foreach ($parent['children'] as &$campus) {
                usort($campus['items'], fn ($a, $b) =>
                    $a['sort_order'] <=> $b['sort_order']
                );
            }

            $parent['children'] = array_values($parent['children']);

            // Direct items first
            if (!empty($parent['direct_items'])) {
                array_unshift($parent['children'], [
                    'campus' => null,
                    'items' => $parent['direct_items'],
                ]);
            }

            unset($parent['direct_items']);

            $response[] = $parent;
        }

        /** ================= FINAL SORT (PARENT LEVEL) ================= */
        usort($response, fn ($a, $b) =>
            ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0)
        );

        return response()->json([
            'menu' => $response,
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
            'data' => $menus,
        ]);
    }


// public function footer()
// {
//     $menus = Menu::with('page')
//         ->where('bar_type', 'Footer')
//         ->orderBy('column_position')
//         ->orderBy('sort_order')
//         ->get();

//     $sections = [];

//     foreach ($menus as $menu) {

//         if (empty($menu->parent_menu)) {
//             continue;
//         }

//         $sectionKey = strtolower(trim($menu->parent_menu));
//         $columnKey  = $menu->column_position ?? 'COL1';

//         /** ================= SECTION ================= */
//         if (!isset($sections[$sectionKey])) {
//             $sections[$sectionKey] = [
//                 'id' => $sectionKey,
//                 'title' => ucwords(str_replace('_', ' ', $sectionKey)),
//                 'columns' => [],
//             ];
//         }

//         /** ================= COLUMN ================= */
//         if (!isset($sections[$sectionKey]['columns'][$columnKey])) {
//             $sections[$sectionKey]['columns'][$columnKey] = [
//                 'column' => $columnKey,
//                 'links' => [],
//                 'groups' => [],
//             ];
//         }

//         /** ================= URL RESOLUTION ================= */
//         $url = $menu->custom_url
//             ?: ($menu->page?->slug ? '/' . $menu->page->slug : '#');

//         /** ================= SIMPLE LINKS ================= */
//         if (empty($menu->campus_type) || strtoupper($menu->campus_type) === 'NONE') {

//             $sections[$sectionKey]['columns'][$columnKey]['links'][] = [
//                 'id' => $menu->id,
//                 'text' => $menu->title ?? '',
//                 'url' => $url,
//                 'description' => $menu->description ?? '',
//                 'image' => $menu->image
//                     ? asset('storage/' . $menu->image)
//                     : null,
//                 'icon' => $menu->icon
//                     ? asset('storage/' . $menu->icon)
//                     : null,
//                 'sort_order' => $menu->sort_order ?? 0,
//             ];

//             continue;
//         }

//         /** ================= CAMPUS GROUPS (COLLEGES) ================= */
//         $groupTitle = strtoupper($menu->campus_type) === 'MAIN'
//             ? 'Main Campus - Wardha'
//             : 'Off Campus - Wanadongri, Nagpur';

//         if (!isset($sections[$sectionKey]['columns'][$columnKey]['groups'][$groupTitle])) {
//             $sections[$sectionKey]['columns'][$columnKey]['groups'][$groupTitle] = [
//                 'groupTitle' => $groupTitle,
//                 'links' => [],
//             ];
//         }

//         $sections[$sectionKey]['columns'][$columnKey]['groups'][$groupTitle]['links'][] = [
//             'id' => $menu->id,
//             'text' => $menu->title ?? '',
//             'url' => $url,
//             'description' => $menu->description ?? '',
//             'image' => $menu->image
//                 ? asset('storage/' . $menu->image)
//                 : null,
//             'sort_order' => $menu->sort_order ?? 0,
//         ];
//     }

//     /** ================= SORTING (HEADER STYLE) ================= */
//     foreach ($sections as &$section) {
//         foreach ($section['columns'] as &$column) {

//             usort($column['links'], fn ($a, $b) =>
//                 $a['sort_order'] <=> $b['sort_order']
//             );

//             foreach ($column['groups'] as &$group) {
//                 usort($group['links'], fn ($a, $b) =>
//                     $a['sort_order'] <=> $b['sort_order']
//                 );
//             }

//             $column['groups'] = array_values($column['groups']);
//         }

//         $section['columns'] = array_values($section['columns']);
//     }

//     return response()->json([
//         'footer' => [
//             'sections' => array_values($sections),
//         ],
//     ]);
// }




   

}