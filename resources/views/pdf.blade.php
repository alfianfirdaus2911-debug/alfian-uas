<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kue - Toko Alfian</title>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #fcf8f8;
            color: #333;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        h2 {
            color: #4a2c2a;
            font-size: 28px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(165, 120, 120, 0.1);
            border: 1px solid #f0e4e4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #fff5f5;
            color: #7d4f4d;
            padding: 16px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #f3e1e1;
        }

        td {
            padding: 16px;
            font-size: 15px;
            color: #555;
            border-bottom: 1px solid #f9f2f2;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #fff9f9;
        }

        .text-center {
            text-align: center;
        }

        /* Badge Stok */
        .badge-stok {
            background-color: #e6f7ed;
            color: #268a4a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        /* Dekorasi Harga */
        .harga {
            font-weight: 600;
            color: #c94a65;
        }
    </style>
</head>
<body>

<div class="container">
    <h2> Data Kue Toko Alfian</h2>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">No</th>
                    <th>Nama Kue</th>
                    <th>Harga</th>
                    <th class="text-center">Stok</th>
                    <th>Deskripsi</th>
                </tr>f
            </thead>
            <tbody>
                @foreach($kues as $kue)
                <tr>
                    <td class="text-center" style="color: #999;">{{ $loop->iteration }}</td>
                    <td style="font-weight: 600; color: #2d3748;">{{ $kue->nama_kue }}</td>
                    <td class="harga">Rp {{ number_format($kue->harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="badge-stok">{{ $kue->stok }} pcs</span>
                    </td>
                    <td style="color: #777; max-width: 300px;">{{ $kue->deskripsi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>