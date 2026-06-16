<form method="POST" enctype="multipart/form-data">

    @csrf

    @if($method == 'edit')
    <div class="form-group mb-2">
        <label>Kode Barang</label>
        <input type="text"
               class="form-control"
               value="{{ $item->kode ?? '' }}"
               readonly>
    </div>
    @endif

    <div class="form-group mb-2">
        <label>Nama</label>
        <input type="text"
               class="form-control"
               name="nama"
               required
               value="{{ old('nama', $item->nama ?? '') }}">
    </div>

    <div class="form-group mb-2">
        <label>Harga Beli</label>
        <input type="number"
               class="form-control"
               name="harga_beli"
               required
               value="{{ old('harga_beli', $item->harga_beli ?? '') }}">
    </div>

    <div class="form-group mb-2">
        <label>Laba (%)</label>
        <input type="number"
               class="form-control"
               name="laba"
               required
               value="{{ old('laba', $item->laba ?? '') }}">
    </div>

    @php
        $selectedSupplier = old('supplier', $item->supplier ?? '');
    @endphp

    <div class="form-group mb-2">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option value="">--Pilih Supplier--</option>
            <option value="Tokopaedi" {{ $selectedSupplier == 'Tokopaedi' ? 'selected' : '' }}>Tokopaedi</option>
            <option value="Bukulapuk" {{ $selectedSupplier == 'Bukulapuk' ? 'selected' : '' }}>Bukulapuk</option>
            <option value="TokoBagas" {{ $selectedSupplier == 'TokoBagas' ? 'selected' : '' }}>TokoBagas</option>
            <option value="E Commurz" {{ $selectedSupplier == 'E Commurz' ? 'selected' : '' }}>E Commurz</option>
            <option value="Blublu" {{ $selectedSupplier == 'Blublu' ? 'selected' : '' }}>Blublu</option>
        </select>
    </div>

    @php
        $selectedJenis = old('jenis', $item->jenis ?? '');
    @endphp

    <div class="form-group mb-2">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option value="">--Pilih Jenis--</option>
            <option value="Obat" {{ $selectedJenis == 'Obat' ? 'selected' : '' }}>Obat</option>
            <option value="Alkes" {{ $selectedJenis == 'Alkes' ? 'selected' : '' }}>Alkes</option>
            <option value="Matkes" {{ $selectedJenis == 'Matkes' ? 'selected' : '' }}>Matkes</option>
            <option value="Umum" {{ $selectedJenis == 'Umum' ? 'selected' : '' }}>Umum</option>
            <option value="ATK" {{ $selectedJenis == 'ATK' ? 'selected' : '' }}>ATK</option>
        </select>
    </div>

    <div class="form-group mb-3">
        <label>Foto Barang</label>
        <input type="file"
               class="form-control"
               name="foto"
               accept="image/*">

        @if($method == 'edit' && !empty($item->foto))
            <div class="mt-2">
                <img src="{{ asset('uploads/master-items/'.$item->foto) }}"
                     width="120"
                     class="img-thumbnail">
            </div>
        @endif
    </div>

    <button class="btn btn-primary mt-3">
        Submit
    </button>

</form>

