<!DOCTYPE html>
<html>
<head>
    <title>Pemetaan CPL terhadap PL</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Pemetaan CPL terhadap Profil Lulusan</h1>
    <table>
        <thead>
            <tr>
                <th>Kode CPL</th>
                @foreach($profilLulusans as $pl)
                    <th>{{ $pl->kode_pl }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($cpls as $cpl)
                <tr>
                    <td>{{ $cpl->kode_cpl }}</td>
                    @foreach($profilLulusans as $pl)
                        @php
                            $mapping = $cpl->profilLulusans()->where('profil_lulusan_id', $pl->id)->first();
                        @endphp
                        <td>{{ $mapping ? $mapping->pivot->bobot : '-' }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>