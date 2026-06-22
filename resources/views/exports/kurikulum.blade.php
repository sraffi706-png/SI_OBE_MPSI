<!DOCTYPE html>
<html>
<head>
    <title>Dokumen Kurikulum</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page {
            margin: 2.5cm;
        }
        body { 
            font-family: 'Times New Roman', serif; 
            font-size: 11pt; 
            line-height: 1.5;
        }
        .kop-surat { 
            margin-bottom: 25px; 
            padding-bottom: 15px; 
            border-bottom: 3px solid #000; 
        }
        /* MEMBUAT TATA LETAK LEBIH RAPI DENGAN TABEL (LEBIH AMAN UNTUK PDF!) */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }
        .logo-cell {
            width: 160px;
            text-align: center;
            padding-right: 30px;
        }
        .teks-cell {
            text-align: left;
        }
        .logo-img { 
            max-width: 140px; 
            max-height: 140px; 
        }
        .nama-univ { 
            font-size: 20pt; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin: 0 0 8px 0; 
            letter-spacing: 0.5px; 
        }
        .nama-fakultas { 
            font-size: 16pt; 
            font-weight: bold; 
            margin: 0 0 6px 0; 
        }
        .nama-prodi { 
            font-size: 13pt; 
            margin: 0 0 8px 0; 
        }
        .detail-kontak { 
            font-size: 11pt; 
            line-height: 1.6; 
            margin: 0;
        }
        h1 { 
            text-align: center; 
            font-size: 16pt; 
            margin: 25px 0; 
            text-transform: uppercase; 
            font-weight: bold; 
        }
        h2 { 
            font-size: 12pt; 
            margin-top: 20px; 
            margin-bottom: 10px; 
            font-weight: bold; 
        }
        h3 { 
            font-size: 11pt; 
            margin-top: 15px; 
            margin-bottom: 8px; 
            font-weight: bold; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 10px; 
            font-size: 10pt; 
        }
        th, td { 
            border: 1px solid #000; 
            padding: 6px; 
            text-align: left; 
        }
        th { 
            background-color: #f0f0f0; 
            font-weight: bold; 
        }
        .section { 
            margin-bottom: 25px; 
        }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            font-size: 9pt; 
            color: #666; 
            border-top: 1px solid #ddd; 
            padding-top: 10px; 
        }
    </style>
</head>
<body>
    <!-- KOP SURAT DENGAN TABEL (TIDAK AMBURADUL!) -->
    <div class="kop-surat">
        <table class="kop-table">
            <tr>
                <td class="logo-cell">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo Universitas"/>
                    @else
                        <div style="width: 120px; height: 120px; border: 2px dashed #ccc; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: #999; font-size: 10pt;">
                            LOGO
                        </div>
                    @endif
                </td>
                <td class="teks-cell">
                    <h2 class="nama-univ">{{ $namaUniversitas }}</h2>
                    <p class="nama-fakultas">{{ $namaFakultas }}</p>
                    <p class="nama-prodi">Program Studi {{ $namaProdi }} - Akreditasi {{ $akreditasiInstitusi }}</p>
                    <p class="detail-kontak">
                        {{ $alamatLengkap }}<br>
                        Telp {{ $nomorTelepon }}{{ $emailResmi ? ', E-mail: ' . $emailResmi : '' }}
                        @if($website)<br>Website: {{ $website }} @endif
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <h1>{{ $headerDokumen }}</h1>

    <div class="section">
        <h2>1. Profil Lulusan</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%">Kode</th>
                    <th style="width: 30%">Nama Profil</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($profilLulusans as $pl)
                    <tr>
                        <td>{{ $pl->kode_pl }}</td>
                        <td>{{ $pl->nama_pl }}</td>
                        <td>{{ $pl->deskripsi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>2. Capaian Pembelajaran Lulusan (CPL)</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 12%">Kode</th>
                    <th style="width: 20%">Kategori</th>
                    <th style="width: 25%">Referensi SN-Dikti</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cpls as $cpl)
                    <tr>
                        <td>{{ $cpl->kode_cpl }}</td>
                        <td>{{ $cpl->kategori }}</td>
                        <td>{{ $cpl->referensi_sndikti }}</td>
                        <td>{{ $cpl->deskripsi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>3. Matriks CPL - Profil Lulusan</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 10%">CPL</th>
                    @foreach ($profilLulusans as $pl)
                        <th style="width: {{ 90 / count($profilLulusans) }}%">{{ $pl->kode_pl }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($cpls as $cpl)
                    <tr>
                        <td>{{ $cpl->kode_cpl }}</td>
                        @foreach ($profilLulusans as $pl)
                            <td style="text-align: center;">
                                @php $mapping = $cpl->profilLulusans->find($pl->id); @endphp
                                {{ $mapping ? $mapping->pivot->bobot : '-' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>4. Bahan Kajian</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%">Kode</th>
                    <th style="width: 30%">Nama</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bahanKajians as $bk)
                    <tr>
                        <td>{{ $bk->kode_bk }}</td>
                        <td>{{ $bk->nama_bk }}</td>
                        <td>{{ $bk->deskripsi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>5. Matriks CPL - Bahan Kajian</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 10%">CPL</th>
                    @foreach ($bahanKajians as $bk)
                        <th style="width: {{ 90 / count($bahanKajians) }}%">{{ $bk->kode_bk }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($cpls as $cpl)
                    <tr>
                        <td>{{ $cpl->kode_cpl }}</td>
                        @foreach ($bahanKajians as $bk)
                            <td style="text-align: center;">
                                {{ $cpl->bahanKajians->contains($bk->id) ? '✓' : '-' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>6. Mata Kuliah dan CPMK</h2>
        @foreach ($mataKuliahs as $mk)
            <div style="margin-bottom: 20px;">
                <h3>{{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS, Semester {{ $mk->semester }})</h3>
                @if ($mk->cpmks->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 12%">Kode CPMK</th>
                                <th>Deskripsi</th>
                                <th style="width: 10%">Bobot</th>
                                <th style="width: 15%">Target</th>
                                <th style="width: 18%">CPL Terkait</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mk->cpmks as $cpmk)
                                <tr>
                                    <td>{{ $cpmk->kode_cpmk }}</td>
                                    <td>{{ $cpmk->deskripsi }}</td>
                                    <td style="text-align: center;">{{ $cpmk->bobot }}%</td>
                                    <td>{{ $cpmk->target }}</td>
                                    <td>
                                        @foreach ($cpmk->cpls as $cpl)
                                            {{ $cpl->kode_cpl }}@if (!$loop->last), @endif
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style="color: #666; font-style: italic;">Belum ada CPMK untuk mata kuliah ini.</p>
                @endif
            </div>
        @endforeach
    </div>

    <div class="footer">
        Dicetak pada {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>
</body>
</html>
