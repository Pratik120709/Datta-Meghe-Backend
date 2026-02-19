<?php

namespace App\Models;

use App\Models\page;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
     protected $fillable = [
        'bar_type',
        'title',
        'link_type',
        'page_id',
        'section_id',
        'custom_url',
        'position',
        'parent_menu',
        'campus_type',
        'icon',
        'image',
        'description',
        'sort_order',
        'micro_page_id',
        'column_position',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function microPage()
    {
        return $this->belongsTo(Page::class, 'micro_page_id');
    }

}