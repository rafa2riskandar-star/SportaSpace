
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kategori SportaSpace</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #333;
            padding: 9px;
            text-align: left;
        }

        th {
            background-color: #e5eaf0;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>LAPORAN KATEGORI OLAHRAGA</h2>
    <p>SPORTASPACE</p>

    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Ikon</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($categories as $no => $category)

            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $category->nama }}</td>
                <td>{{ $category->ikon }}</td>
                <td>{{ $category->deskripsi }}</td>
                <td>{{ $category->status }}</td>
            </tr>

            @empty

            <tr>
                <td colspan="5" style="text-align:center">
                    Tidak ada data kategori.
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

    <div class="footer">
        <p>
            Dicetak pada:
            {{ date('d-m-Y') }}
        </p>
    </div>

</body>
</html>
