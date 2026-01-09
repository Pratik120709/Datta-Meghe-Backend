<?php

namespace App\Models;

use App\Models\MicroPage;
use Illuminate\Database\Eloquent\Model;

class pagesection extends Model
{
    protected $table = 'pagesections';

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

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
    }
    
    public function microPages()
    {
        return $this->hasMany(MicroPage::class, 'page_section_id', 'ps_id');
    }

}