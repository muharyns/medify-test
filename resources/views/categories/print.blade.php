<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Kategori</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px;
        }
        table th {
            background: #f2f2f2;
        }
        footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>

<h2>Detail Kategori</h2>

<p><b>Kode Kategori:</b> {{ $category->kode }}</p>
<p><b>Nama Kategori:</b> {{ $category->nama }}</p>

<br>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Item</th>
            <th>Nama Item</th>
            <th>Harga Beli</th>
            <th>Supplier</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($category->masterItems as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ number_format($item->harga_beli) }}</td>
                <td>{{ $item->supplier }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" align="center">Tidak ada item</td>
            </tr>
        @endforelse
    </tbody>
</table>

<footer>
    Dicetak pada: {{ $printedAt }}
</footer>

</body>
</html>
