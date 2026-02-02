<?php

namespace App\Models;

use App\Models\page;
use Illuminate\Database\Eloquent\Model;

class AnnouncementsBulletin extends Model
{
    protected $table = 'announcements_bulletins';

    protected $fillable = [
        'page_type',
        'category',
        'pdf',
        'title',
        'page_id',
        'date',
    ];

    public function page()
    {
        return $this->belongsTo(page::class);
    }

    protected $casts = [
        'date' => 'date',
    ];

}