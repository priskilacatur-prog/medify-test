@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h4>Master Items</h4>
        <a href="{{ url('master-items/create') }}" class="btn btn-primary">
            + Tambah Item
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Harga Beli</th>
                <th>Laba</th>
                <th>Harga Jual</th>
                <th>Supplier</th>
                <th>Jenis</th>
                <th>Foto</th>
            </tr>
        </thead>

        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->harga_beli }}</td>
                <td>{{ $item->laba }}%</td>
                <td>{{ $item->harga_jual }}</td>
                <td>{{ $item->supplier->nama ?? '-' }}</td>
                <td>{{ $item->jenis->nama ?? '-' }}</td>
                <td>
                    @if($item->foto)
                        <img src="{{ asset('uploads/' . $item->foto) }}" width="60">
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection