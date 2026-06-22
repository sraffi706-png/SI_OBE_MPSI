<!DOCTYPE html>
<html>
<head>
    <title>Pemetaan CPL ke Bahan Kajian</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #ddd; padding: 4px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Pemetaan CPL ke Bahan Kajian</h1>
    <table>
        <thead>
            <tr>
                <th>CPL</th>
                @foreach ($bahanKajians as $bk)
                    <th>{{ $bk->kode_bk }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($cpls as $cpl)
                <tr>
                    <td>{{ $cpl->kode_cpl }}</td>
                    @php
                        $mappedBkIds = $cpl->bahanKajians->pluck('id')->toArray();
                    @endphp
                    @foreach ($bahanKajians as $bk)
                        <td>{{ in_array($bk->id, $mappedBkIds) ? '✓' : '' }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
