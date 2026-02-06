@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Kategori Items</h4>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>

    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <input name="kode" class="form-control" placeholder="Kode"
                   value="{{ request('kode') }}">
        </div>
        <div class="col-md-3">
            <input name="nama" class="form-control" placeholder="Nama"
                   value="{{ request('nama') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-secondary">Filter</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode</th>
                <th>Nama</th>
                <th width="25%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->kode }}</td>
                <td>{{ $cat->nama }}</td>
                <td>
                    <a href="{{ route('categories.show',$cat->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('categories.edit',$cat->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('categories.destroy',$cat->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus kategori?')"
                                class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
