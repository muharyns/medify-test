@extends('layouts.app')

@section('content')
<div class="container">
    <h4>{{ $method == 'create' ? 'Tambah' : 'Edit' }} Kategori</h4>

    <form method="POST"
          action="{{ $method == 'create'
                    ? route('categories.store')
                    : route('categories.update',$category->id) }}">
        @csrf
        @if($method == 'edit')
            @method('PUT')
        @endif

        <div class="mb-3">
            <label>Kode</label>
            <input name="kode" class="form-control"
                   value="{{ old('kode',$category->kode) }}">
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input name="nama" class="form-control"
                   value="{{ old('nama',$category->nama) }}">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
