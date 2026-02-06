@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Detail Kategori</h4>

    <div class="mb-3">
        <p><b>Kode:</b> {{ $category->kode }}</p>
        <p><b>Nama:</b> {{ $category->nama }}</p>
    </div>

    <hr>

    <h5>List Item dengan Kategori Ini</h5>

    @if($category->masterItems->count() > 0)
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Item</th>
                    <th>Nama Item</th>
                      <a href="{{ route('categories.print', $category->id) }}"
       class="btn btn-danger mb-3">
        Download PDF
    </a>
                </tr>
            </thead>
            <tbody>
                @foreach($category->masterItems as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">Belum ada item yang menggunakan kategori ini.</p>
    @endif

    <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">
        Kembali
    </a>
</div>
@endsection
