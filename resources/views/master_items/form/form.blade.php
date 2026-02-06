<form method="POST" enctype="multipart/form-data">
    @csrf

    @if($method == 'edit')
    <div class="form-group mb-3">
        <label>Kode Barang</label>
        <input type="text"
               class="form-control"
               name="kode_barang"
               required
               readonly
               value="{{ $item->kode ?? '' }}">
    </div>
    @endif

    <div class="form-group mb-3">
        <label>Nama</label>
        <input type="text"
               class="form-control"
               name="nama"
               required
               value="{{ $item->nama ?? '' }}">
    </div>

    <div class="form-group mb-3">
        <label>Kategori</label>
        <select name="categories[]" class="form-control" multiple>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @if(isset($item) && isset($item->categories) && $item->categories->contains($category->id))
                        selected
                    @endif
                >
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group mb-3">
        <label>Harga Beli</label>
        <input type="number"
               class="form-control"
               name="harga_beli"
               required
               value="{{ $item->harga_beli ?? '' }}">
    </div>

    <div class="form-group mb-3">
        <label>Laba (dalam persen)</label>
        <input type="number"
               class="form-control"
               name="laba"
               required
               value="{{ $item->laba ?? '' }}">
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group mb-3">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option value="" @if($selected == '') selected @endif>--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <option @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group mb-3">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option value="" @if($selected == '') selected @endif>--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option @if($selected == 'Umum') selected @endif>Umum</option>
            <option @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <div class="form-group mb-3">
        <label>Foto Item</label>
        <input type="file" name="foto" class="form-control">
        @if(isset($item) && $item->foto)
            <div class="mt-2">
                <img src="{{ asset('storage/items/'.$item->foto) }}" alt="Foto Item" width="100">
            </div>
        @endif
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
