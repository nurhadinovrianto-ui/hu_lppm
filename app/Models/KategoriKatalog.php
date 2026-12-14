<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKatalog extends Model
{
    protected $table = 'mst_kategori_katalog';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori', 'is_aktif'];
}
