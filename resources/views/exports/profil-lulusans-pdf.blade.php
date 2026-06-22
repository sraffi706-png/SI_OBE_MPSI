<!DOCTYPE html>
<html>
<head>
    <title>Profil Lulusan</title>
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
    <h1>Daftar Profil Lulusan</h1>
    <table>
        <thead>
            <tr>
                <th>Kode PL</th>
                <th>Nama PL</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($profilLulusans as $pl)
                <tr>
                    <td>{{ $pl->kode_pl }}</td>
                    <td>{{ $pl->nama_pl }}</td>
                    <td>{{ $pl->deskripsi }}</td>
                    <td>{{ $pl->status ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
