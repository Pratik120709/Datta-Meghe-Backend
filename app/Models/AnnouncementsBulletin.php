<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnouncementsBulletin extends Model
{
    protected $table = 'announcements_bulletins';

    protected $fillable = [
        'page_type',
        'category_id',
        'pdf',
        'title',
        'page_id',
        'date',
    ];

    public function page()
    {
        return $this->belongsTo(page::class);
    }

    public function category()
    {
        return $this->belongsTo(AnnouncementCategory::class, 'category_id');
    }

    protected $casts = [
        'date' => 'date',
    ];
}