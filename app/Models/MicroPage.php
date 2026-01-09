<?php

namespace App\Models;

use App\Models\pagesection;
use Illuminate\Database\Eloquent\Model;

class MicroPage extends Model
{
    protected $table = 'micro_pages';
    protected $primaryKey = 'mp_id';   // ✅ VERY IMPORTANT
    public $incrementing = true;

    protected $fillable = [
        'page_section_id',
        'title',
        'slug',
        'content',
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