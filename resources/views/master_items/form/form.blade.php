<form action="{{ isset($item) ? route('master-items.update', $item->id) : route('master-items.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    @if(isset($item))
        @method('PUT')
    @endif

    <!-- Nama -->
    <div class="form-group mb-2">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama"
               value="{{ $item->nama ?? '' }}" required>
    </div>

    <!-- Harga Beli -->
    <div class="form-group mb-2">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli"
               value="{{ $item->harga_beli ?? '' }}" required>
    </div>

    <!-- Laba -->
    <div class="form-group mb-2">
        <label>Laba (%)</label>
        <input type="number" class="form-control" name="laba"
               value="{{ $item->laba ?? '' }}" required>
    </div>

    <!-- Supplier (FIX) -->
    <div class="form-group mb-2">
        <label>Supplier</label>
        <select class="form-control" name="supplier_id" required>
            <option value="">--Pilih Supplier--</option>

            <option value="1" {{ (isset($item) && $item->supplier_id == 1) ? 'selected' : '' }}>Tokopaedi</option>
            <option value="2" {{ (isset($item) && $item->supplier_id == 2) ? 'selected' : '' }}>Bukalapak</option>
            <option value="3" {{ (isset($item) && $item->supplier_id == 3) ? 'selected' : '' }}>TokoBagas</option>
            <option value="4" {{ (isset($item) && $item->supplier_id == 4) ? 'selected' : '' }}>E Commurz</option>
            <option value="5" {{ (isset($item) && $item->supplier_id == 5) ? 'selected' : '' }}>Blublu</option>
        </select>
    </div>

    <!-- Jenis (FIX) -->
    <div class="form-group mb-2">
        <label>Jenis</label>
        <select class="form-control" name="jenis_id" required>
            <option value="">--Pilih Jenis--</option>

            <option value="1" {{ (isset($item) && $item->jenis_id == 1) ? 'selected' : '' }}>Obat</option>
            <option value="2" {{ (isset($item) && $item->jenis_id == 2) ? 'selected' : '' }}>Alkes</option>
            <option value="3" {{ (isset($item) && $item->jenis_id == 3) ? 'selected' : '' }}>Matkes</option>
            <option value="4" {{ (isset($item) && $item->jenis_id == 4) ? 'selected' : '' }}>Umum</option>
            <option value="5" {{ (isset($item) && $item->jenis_id == 5) ? 'selected' : '' }}>ATK</option>
        </select>
    </div>

    <!-- Foto -->
    <div class="form-group mb-2">
        <label>Foto Barang</label>
        <input type="file" class="form-control" name="foto">
    </div>

    @if(isset($item) && $item->foto)
        <img src="{{ asset('uploads/'.$item->foto) }}" width="80">
    @endif

    <button type="submit" class="btn btn-primary mt-3">
        Simpan
    </button>

</form>