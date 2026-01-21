<?php

namespace App\Models;

use App\Models\PageSection;
use Illuminate\Database\Eloquent\Model;

class MicroPage extends Model
{
    protected $table = 'micro_pages';
    protected $primaryKey = 'mp_id';   
    public $incrementing = true;

    protected $fillable = [
        'page_section_id',
        'page_slug',
        'cta_key',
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
        return $this->belongsTo(PageSection::class, 'page_section_id', 'ps_id');
    }

    public function microPages()
    {
        return $this->hasMany(MicroPage::class, 'page_section_id');
    }

}