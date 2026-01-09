<?php

namespace App\Models;

use App\Models\pagesection;
use Illuminate\Database\Eloquent\Model;

class MicroPage extends Model
{
    protected $fillable = [
        'page_section_id',
        'title',
        'slug',
        'content',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'content' => 'array'
    ];

    public function pageSection()
    {
        return $this->belongsTo(pagesection::class, 'page_section_id', 'ps_id');
    }
}