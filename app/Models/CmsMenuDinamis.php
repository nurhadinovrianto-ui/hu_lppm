<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsMenuDinamis extends Model
{
    use HasFactory;

    protected $table = 'cms_menu_dinamis';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'label',
        'url',
        'icon',
        'is_aktif',
        'urutan',
    ];
}
