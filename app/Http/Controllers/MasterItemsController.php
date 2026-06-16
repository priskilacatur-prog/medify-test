<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\Supplier;
use App\Models\Jenis;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterItem::with(['supplier', 'jenis']);

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        if ($request->filled('harga_min')) {
            $query->where('harga_beli', '>=', $request->harga_min);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga_beli', '<=', $request->harga_max);
        }

        $items = $query->get();

        return view('master_items.index', compact('items'));
    }

    public function create()
    {
        return view('master_items.create', [
            'suppliers' => Supplier::all(),
            'jenis' => Jenis::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'harga_beli' => 'required|numeric',
            'laba' => 'required|numeric',
            'supplier_id' => 'required|exists:suppliers,id',
            'jenis_id' => 'required|exists:jenis,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoName = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fotoName);
        }

        $harga_jual = $request->harga_beli + ($request->harga_beli * $request->laba / 100);

        MasterItem::create([
            'nama' => $request->nama,
            'harga_beli' => $request->harga_beli,
            'laba' => $request->laba,
            'harga_jual' => $harga_jual,
            'supplier_id' => $request->supplier_id,
            'jenis_id' => $request->jenis_id,
            'foto' => $fotoName,
        ]);

        return redirect()->route('master-items.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = MasterItem::findOrFail($id);

        return view('master_items.edit', [
            'item' => $item,
            'suppliers' => Supplier::all(),
            'jenis' => Jenis::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = MasterItem::findOrFail($id);

        $request->validate([
            'nama' => 'required|string',
            'harga_beli' => 'required|numeric',
            'laba' => 'required|numeric',
            'supplier_id' => 'required|exists:suppliers,id',
            'jenis_id' => 'required|exists:jenis,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoName = $item->foto;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fotoName);
        }

        $harga_jual = $request->harga_beli + ($request->harga_beli * $request->laba / 100);

        $item->update([
            'nama' => $request->nama,
            'harga_beli' => $request->harga_beli,
            'laba' => $request->laba,
            'harga_jual' => $harga_jual,
            'supplier_id' => $request->supplier_id,
            'jenis_id' => $request->jenis_id,
            'foto' => $fotoName,
        ]);

        return redirect()->route('master-items.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = MasterItem::findOrFail($id);

        if ($item->foto && file_exists(public_path('uploads/' . $item->foto))) {
            unlink(public_path('uploads/' . $item->foto));
        }

        $item->delete();

        return redirect()->route('master-items.index')
            ->with('success', 'Data berhasil dihapus');
    }
}