<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) {
            $data_search->where('kode', $kode);
        }

        if (!empty($nama)) {
            $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        if ($hargamin !== null && $hargamin !== '') {
            $data_search->where('harga_beli', '>=', $hargamin);
        }

        if ($hargamax !== null && $hargamax !== '') {
            $data_search->where('harga_beli', '<=', $hargamax);
        }

        $data_search = $data_search
            ->select(
                'kode',
                'nama',
                'jenis',
                'harga_beli',
                'laba',
                'supplier'
            )
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = null;
        } else {
            $item = MasterItem::findOrFail($id);
        }

        return view('master_items.form.index', [
            'item' => $item,
            'method' => $method
        ]);
    }

    public function singleView($kode)
    {
        $data = MasterItem::where('kode', $kode)->firstOrFail();

        return view('master_items.single.index', [
            'data' => $data
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'laba' => 'required|numeric|min:0',
            'supplier' => 'required',
            'jenis' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($method == 'new') {

            $data_item = new MasterItem();

            $kode = MasterItem::count() + 1;
            $kode = str_pad(
                $kode,
                5,
                '0',
                STR_PAD_LEFT
            );

        } else {

            $data_item = MasterItem::findOrFail($id);

            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        if ($request->hasFile('foto')) {

            if (
                $method == 'edit' &&
                !empty($data_item->foto) &&
                file_exists(
                    public_path(
                        'uploads/master-items/' .
                        $data_item->foto
                    )
                )
            ) {
                unlink(
                    public_path(
                        'uploads/master-items/' .
                        $data_item->foto
                    )
                );
            }

            $file = $request->file('foto');

            $filename =
                time() . '_' .
                $file->getClientOriginalName();

            $file->move(
                public_path('uploads/master-items'),
                $filename
            );

            $data_item->foto = $filename;
        }

        $data_item->save();

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);

        if (
            !empty($item->foto) &&
            file_exists(
                public_path(
                    'uploads/master-items/' .
                    $item->foto
                )
            )
        ) {
            unlink(
                public_path(
                    'uploads/master-items/' .
                    $item->foto
                )
            );
        }

        $item->delete();

        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();

        foreach ($data as $item) {

            $kode = str_pad(
                $item->id,
                5,
                '0',
                STR_PAD_LEFT
            );

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();

            $item->save();
        }

        return 'Success';
    }

    private function getRandomSupplier()
    {
        $array = [
            'Tokopaedi',
            'Bukulapuk',
            'TokoBagas',
            'E Commurz',
            'Blublu'
        ];

        return $array[rand(0, 4)];
    }

    private function getRandomJenis()
    {
        $array = [
            'Obat',
            'Alkes',
            'Matkes',
            'Umum',
            'ATK'
        ];

        return $array[rand(0, 4)];
    }
}
