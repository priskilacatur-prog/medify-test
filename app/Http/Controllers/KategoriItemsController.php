<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index(Request $request)
{
    $data = KategoriItem::query();

    if ($request->nama) {
        $data->where(
            'nama',
            'LIKE',
            '%' . $request->nama . '%'
        );
    }

    if ($request->kategori) {
        $data->where(
            'kode',
            $request->kategori
        );
    }

    $data = $data->get();

    return view(
        'kategori_items.index',
        compact('data')
    );
}
}
