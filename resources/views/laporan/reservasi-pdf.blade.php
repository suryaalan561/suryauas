<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi Lapangan Futsal</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:11px;
            color:#333;
            margin:30px;
        }

        .header{
            text-align:center;
            border-bottom:3px solid #2563eb;
            padding-bottom:12px;
            margin-bottom:20px;
        }

        .header h1{
            margin:0;
            font-size:22px;
            color:#1e3a8a;
        }

        .header h3{
            margin:5px 0;
            font-size:14px;
            color:#555;
            font-weight:normal;
        }

        .info{
            width:100%;
            margin-bottom:15px;
        }

        .info td{
            padding:3px 0;
            border:none;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#2563eb;
            color:white;
            padding:8px;
            border:1px solid #999;
            text-align:center;
            font-size:11px;
        }

        table td{
            border:1px solid #999;
            padding:7px;
            vertical-align:middle;
        }

        tbody tr:nth-child(even){
            background:#f5f9ff;
        }

        .center{
            text-align:center;
        }

        .right{
            text-align:right;
        }

        .footer{
            margin-top:30px;
            text-align:right;
        }

        .signature{
            margin-top:60px;
        }
    </style>

</head>
<body>

    <div class="header">

        <h1>LAPORAN RESERVASI LAPANGAN FUTSAL</h1>

        <h3>Sistem Reservasi Lapangan Futsal</h3>

    </div>

    <table class="info">

        <tr>
            <td width="120"><strong>Tanggal Cetak</strong></td>
            <td>: {{ date('d F Y') }}</td>
        </tr>

        <tr>
            <td><strong>Total Data</strong></td>
            <td>: {{ count($reservasis) }} Reservasi</td>
        </tr>

    </table>

    <table>

        <thead>

            <tr>
                <th width="35">No</th>
                <th>Member</th>
                <th>Lapangan</th>
                <th width="120">Tanggal</th>
                <th width="70">Jam</th>
                <th width="55">Durasi</th>
                <th width="110">Total Bayar</th>
                <th width="80">Status</th>
            </tr>

        </thead>

        <tbody>

        @forelse($reservasis as $reservasi)

            <tr>

                <td class="center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $reservasi->user->name }}
                </td>

                <td>
                    {{ $reservasi->lapangan->nama_lapangan }}
                </td>

                <td class="center">
                    {{ date('d-m-Y', strtotime($reservasi->tanggal)) }}
                </td>

                <td class="center">
                    {{ $reservasi->jam_mulai }}
                </td>

                <td class="center">
                    {{ $reservasi->durasi }} Jam
                </td>

                <td class="right">
                    Rp {{ number_format($reservasi->total_bayar,0,',','.') }}
                </td>

                <td class="center">
                    {{ ucfirst($reservasi->status) }}
                </td>

            </tr>

        @empty

            <tr>

                <td colspan="8" class="center">
                    Tidak ada data reservasi.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    <div class="footer">

        <p>
            Dicetak pada {{ date('d F Y') }}
        </p>

        <div class="signature">

            <strong>Administrator</strong>

            <br><br><br>

            _______________________

        </div>

    </div>

</body>
</html>