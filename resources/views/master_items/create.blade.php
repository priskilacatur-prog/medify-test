@extends('layouts.app')

@section('content')
<div class="container">

    <a href="{{ url('master-items') }}" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <div class="card">
        <div class="card-header">
            Tambah Master Item
        </div>

        <div class="card-body">
            @include('master_items.form.form')
        </div>
    </div>

</div>
@endsection