<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriItem extends Model
{
    protected $fillable = [
        'kode',
        'nama'
    ];

    public function items()
    {
        return $this->belongsToMany(
            MasterItem::class,
            'kategori_item_master_item'
        );
    }
}