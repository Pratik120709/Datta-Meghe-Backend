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
        $menus = Menu::where('bar_type', 'Header')
            ->orderBy('sort_order')
            ->get()
            ->groupBy(['position', 'parent_group']);

        return response()->json([
            'success' => true,
            'data' => $menus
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