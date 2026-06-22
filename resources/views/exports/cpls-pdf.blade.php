<!DOCTYPE html>
<html>
<head>
    <title>Daftar CPL</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Daftar CPL Prodi</h1>
    <table>
        <thead>
            <tr>
                <th>Kode CPL</th>
                <th>Kategori</th>
                <th>Referensi SN-DIKTI</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cpls as $cpl)
                <tr>
                    <td>{{ $cpl->kode_cpl }}</td>
                    <td>{{ $cpl->kategori }}</td>
                    <td>{{ $cpl->referensi_sndikti }}</td>
                    <td>{{ $cpl->deskripsi }}</td>
                    <td>{{ $cpl->status ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>