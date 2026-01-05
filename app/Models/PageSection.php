<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $table = 'pages_sections';

    protected $primaryKey = 'ps_id';

    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false; // only if table has no timestamps

    protected $fillable = [
        'page_id',
        'section_key',
        'section_content',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'section_content' => 'array'
    ];
}