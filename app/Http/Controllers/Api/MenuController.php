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
                        ?? ($menu->page?->slug ? '/'.$menu->page->slug : '#'),
                    'position' => $menu->position,
                    'sort_order' => $menu->sort_order,
                    'image' => $menu->image
                        ? asset('storage/'.$menu->image)
                        : null,
                ];

                continue;
            }

            /** ================= PARENT MENU ================= */
            $parentKey = $menu->parent_menu;

            if (! isset($parentBuckets[$parentKey])) {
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
                        ?? ($menu->page?->slug ? '/'.$menu->page->slug : '#'),
                    'sort_order' => $menu->sort_order,
                    'image' => $menu->image
                        ? asset('storage/'.$menu->image)
                        : null,
                    'description' => $menu->description ?? '',
                ];

                continue;
            }

            /** ================= CAMPUS BASED ITEMS ================= */
            $campusLabel = strtoupper($menu->campus_type) === 'MAIN'
                ? 'Main Campus - Wardha'
                : 'Off Campus - Nagpur';

            if (! isset($parentBuckets[$parentKey]['children'][$campusLabel])) {
                $parentBuckets[$parentKey]['children'][$campusLabel] = [
                    'campus' => $campusLabel,
                    'items' => [],
                ];
            }

            $parentBuckets[$parentKey]['children'][$campusLabel]['items'][] = [
                'id' => $menu->id,
                'title' => $menu->title,
                'slug' => $menu->custom_url
                    ?? ($menu->page?->slug ? '/'.$menu->page->slug : '#'),
                'sort_order' => $menu->sort_order,
                'image' => $menu->image
                    ? asset('storage/'.$menu->image)
                    : null,
                'description' => $menu->description ?? '',
            ];
        }

        /** ================= SORT CHILD ITEMS ================= */
        foreach ($parentBuckets as &$parent) {

            // Sort direct items
            usort($parent['direct_items'], fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
            );

            // Sort campus items
            foreach ($parent['children'] as &$campus) {
                usort($campus['items'], fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                );
            }

            $parent['children'] = array_values($parent['children']);

            // Direct items first
            if (! empty($parent['direct_items'])) {
                array_unshift($parent['children'], [
                    'campus' => null,
                    'items' => $parent['direct_items'],
                ]);
            }

            unset($parent['direct_items']);

            $response[] = $parent;
        }

        /** ================= FINAL SORT (PARENT LEVEL) ================= */
        usort($response, fn ($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0)
        );

        return response()->json([
            'menu' => $response,
        ]);
    }

    // public function footer()
    // {
    //     $menus = Menu::where('bar_type', 'Footer')
    //         ->orderBy('sort_order')
    //         ->get()
    //         ->groupBy(['position', 'parent_group', 'column_position']);

    //     return response()->json([
    //         'success' => true,
    //         'data' => $menus,
    //     ]);
    // }

    public function footer()
    {
        $menus = Menu::with('page')
            ->where('bar_type', 'Footer')
            ->orderBy('sort_order', 'asc')
            ->get();

        $response = [];

        foreach ($menus as $menu) {

            $position = $menu->position ?? 'Footer';
            $column = $menu->column_position ?? 'COL1';
            $parent = $menu->parent_menu ?? 'general';

            $response[$position] ??= [];
            $response[$position][$column] ??= [
                'title' => $column === 'COL1'
                    ? null
                    : ucwords(str_replace('_', ' ', $parent)),
            ];

            /** ===== SLUG ===== */
            $slug = '#';
            if (! empty($menu->custom_url)) {
                $slug = $menu->custom_url;
            } elseif (! empty($menu->page_id) && $menu->page) {
                $slug = '/'.$menu->page->slug;
            }

            $item = [
                'id' => $menu->id,
                'title' => $menu->title,
                'slug' => $slug,
                'sort_order' => $menu->sort_order,
                'image' => $menu->image
                    ? asset('storage/'.$menu->image)
                    : null,
                'icon' => $menu->icon
                    ? asset('storage/'.$menu->icon)
                    : null,
                'description' => $menu->description ?? '',
            ];

            /** ===== COL1 (multiple parent blocks) ===== */
            if ($column === 'COL1') {

                $response[$position][$column]['sections'][$parent][] = $item;

            }
            /** ===== COL3 (campus wise – Colleges) ===== */
            elseif (
                ! empty($menu->campus_type) &&
                strtoupper($menu->campus_type) !== 'NONE'
            ) {

                $campusLabel = strtoupper($menu->campus_type) === 'MAIN'
                    ? 'Main Campus - Wardha'
                    : 'Off Campus - Nagpur';

                $response[$position][$column]['campus'][$campusLabel][] = $item;

            }
            /** ===== COL2 / COL4 (simple list) ===== */
            else {

                $response[$position][$column]['items'][] = $item;

            }
        }

        /** ===== SORTING ===== */
        foreach ($response as &$positions) {
            foreach ($positions as &$columns) {

                if (isset($columns['sections'])) {
                    foreach ($columns['sections'] as &$group) {
                        usort($group, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                        );
                    }
                }

                if (isset($columns['items'])) {
                    usort($columns['items'], fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                    );
                }

                if (isset($columns['campus'])) {
                    foreach ($columns['campus'] as &$campusItems) {
                        usort($campusItems, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                        );
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => $response,
        ]);
    }
}