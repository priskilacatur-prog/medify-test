<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Supplier;
use App\Models\Jenis;
use App\Models\KategoriItem;

class MasterItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_items';

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_id');
    }

    // Relasi Many-to-Many dengan Kategori Item
    public function kategoris()
    {
        return $this->belongsToMany(
            KategoriItem::class,
            'kategori_item_master_item',
            'master_item_id',
            'kategori_item_id'
        );
    }
}