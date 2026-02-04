<?php

namespace App\Models;

use App\Models\PageSection;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = [
        'page_title',
        'page_title_code',
        'slug',
        'page_type',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status'
    ];

     public function sections()
    {
        return $this->hasMany(PageSection::class, 'page_id');
    }
}