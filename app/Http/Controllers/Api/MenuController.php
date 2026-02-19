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
            ->orderBy('sort_order', 'asc')
            ->get();

        $response = [];
        $parentBuckets = [];

        foreach ($menus as $menu) {

            /** ================= NORMAL MENU ================= */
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

            /**
             * =====================================================
             * DIRECT ITEMS
             * - Non-academics parents
             * - OR campus_type NONE / empty
             * =====================================================
             */
            if (
                $parentKey !== 'academics' ||
                empty($menu->campus_type) ||
                strtoupper($menu->campus_type) === 'NONE'
            ) {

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

            /**
             * =====================================================
             * CAMPUS BASED ITEMS (ONLY FOR ACADEMICS)
             * =====================================================
             */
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

        /** ================= SORT & FINAL SHAPING ================= */
        foreach ($parentBuckets as &$parent) {

            // sort direct items
            usort($parent['direct_items'], fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
            );

            // sort campus items (academics only)
            foreach ($parent['children'] as &$campus) {
                usort($campus['items'], fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                );
            }

            $parent['children'] = array_values($parent['children']);

            // direct items first (no campus key)
            if (! empty($parent['direct_items'])) {
                array_unshift($parent['children'], [
                    'items' => $parent['direct_items'],
                ]);
            }

            unset($parent['direct_items']);

            $response[] = $parent;
        }

        /** ================= FINAL PARENT SORT ================= */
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
            $parent = $menu->parent_menu; // can be null

            $response[$position] ??= [];
            $response[$position][$column] ??= [];

            /** ---------- SLUG ---------- */
            $slug = '#';
            if (! empty($menu->custom_url)) {
                $slug = $menu->custom_url;
            } elseif (! empty($menu->page_id) && $menu->page) {
                $slug = '/'.$menu->page->slug;
            } elseif ($menu->link_type === 'micro_page' && $menu->microPage) {
                $slug = '/'.$menu->microPage->slug;
            }

            $item = [
                'id' => $menu->id,
                'title' => $menu->title,
                'slug' => $slug,
                'sort_order' => $menu->sort_order,
                'image' => $menu->image
                    ? asset('storage/'.$menu->image)
                    : null,
                'icon' => $menu->icon ?? null,
                'description' => $menu->description ?? '',
                'page_type' => $menu->page?->page_type ?? null,
            ];

            /**
             * ================= CASE 3
             * Column + Parent + Campus
             */
            if (
                $parent &&
                ! empty($menu->campus_type) &&
                strtoupper($menu->campus_type) !== 'NONE'
            ) {

                $response[$position][$column][$parent]['title']
                    ??= ucwords(str_replace('_', ' ', $parent));

                $campusLabel = strtoupper($menu->campus_type) === 'MAIN'
                    ? 'Main Campus - Wardha'
                    : 'Off Campus - Nagpur';

                $response[$position][$column][$parent]['campus'][$campusLabel][] = $item;
            }

            /**
             * ================= CASE 1
             * Column + Parent
             */
            elseif ($parent) {

                $response[$position][$column][$parent]['title']
                    ??= ucwords(str_replace('_', ' ', $parent));

                $response[$position][$column][$parent]['items'][] = $item;
            }

            /**
             * ================= CASE 2
             * Only Column
             */
            else {
                $response[$position][$column]['items'][] = $item;
            }
        }

        /** ---------- SORTING ---------- */
        foreach ($response as &$positions) {
            foreach ($positions as &$columns) {
                foreach ($columns as &$blocks) {

                    if (isset($blocks['items'])) {
                        usort($blocks['items'], fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                        );
                    }

                    if (isset($blocks['campus'])) {
                        foreach ($blocks['campus'] as &$campusItems) {
                            usort($campusItems, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']
                            );
                        }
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