<table class="table table-bordered" id="table">
    <thead>
        <tr>
           
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga Beli</th>
            <th>Supplier</th>
             <th>Foto</th>
            <th>Aksi</th> <!-- Kolom untuk button view/edit/delete -->
        </tr>
    </thead>
    <tbody>
        @forelse ($items as $item)
            <tr>
                
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ number_format($item->harga_beli) }}</td>
                <td>{{ $item->supplier }}</td>
                <td>
                    @if($item->foto)
                        <img src="{{ asset('storage/items/' . $item->foto) }}" alt="Foto Item" width="50">
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('master-items.single', $item->kode) }}" class="btn btn-sm btn-info">View</a>
                    <!--  -->
                    <form action="{{ route('master-items.delete', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Apakah anda yakin ingin menghapus item ini?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Data tidak ditemukan</td>
            </tr>
        @endforelse
    </tbody>
</table>
