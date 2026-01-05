<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionMaster extends Model
{
     protected $table = 'sections_master';

     protected $primaryKey = 'sec_id';

    public $incrementing = true;   
    protected $keyType = 'int';

    protected $fillable = [
        'sec_id',
        'section_name',
        'section_key',
        'form_schema',
        'view_file',
        'status'
    ];

    protected $casts = [
        'form_schema' => 'array'
    ];
}