<!DOCTYPE html>
<html>
<head>
    <title>Bahan Kajian</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Daftar Bahan Kajian</h1>
    <table>
        <thead>
            <tr>
                <th>Kode BK</th>
                <th>Nama Bahan Kajian</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bahanKajians as $bk)
                <tr>
                    <td>{{ $bk->kode_bk }}</td>
                    <td>{{ $bk->nama_bk }}</td>
                    <td>{{ $bk->deskripsi }}</td>
                    <td>{{ $bk->status ? 'Aktif' : 'Non-Aktif' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
