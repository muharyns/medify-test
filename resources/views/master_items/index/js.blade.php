<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {

    var table = $('#table').DataTable({
        searching: false,
        ordering: true,
        order: [[1, 'desc']], // urut berdasarkan Kode
        columnDefs: [
            { orderable: false, targets: [0,5] } // Foto dan Aksi tidak bisa di-sort
        ]
    });

    getData();

    $('.btn-get-data').on('click', function () {
        getData();
    });

    function getData() {

        $('#loading-filter').show();

        let filter_kode = $('#filter-kode').val();
        let filter_nama = $('#filter-nama').val();
        let filter_harga_min = $('#filter-harga-min').val();
        let filter_harga_max = $('#filter-harga-max').val();

        table.clear().draw();

        $.ajax({
            url: '{{ url("master-items/search") }}',
            dataType: 'json',
            data: {
                kode: filter_kode,
                nama: filter_nama,
                hargamin: filter_harga_min,
                hargamax: filter_harga_max
            },
            success: function (results) {

                let data = results.data;

                $.each(data, function (index, item) {

                    let fotoHtml = item.foto 
                        ? '<img src="/storage/items/'+item.foto+'" width="50">' 
                        : '-';

                    let aksiHtml = `
                        <a href="/master-items/view/${item.kode}" class="btn btn-sm btn-info">View</a>
                        <a href="/master-items/form/edit/${item.id}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/master-items/delete/${item.id}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">Delete</a>
                    `;

                    table.row.add([
                      
                        item.kode,
                        item.nama,
                        Number(item.harga_beli).toLocaleString(),
                        item.supplier,
                          fotoHtml,
                        aksiHtml
                    ]);
                });

                table.draw();
                $('#loading-filter').hide();
            },
            error: function () {
                alert('Terjadi kesalahan server');
                $('#loading-filter').hide();
            }
        });
    }

});
</script>
