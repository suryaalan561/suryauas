<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Reservasi Lapangan Futsal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fb;
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
        }

        .navbar{
            background:linear-gradient(90deg,#1e3a8a,#2563eb) !important;
            box-shadow:0 5px 20px rgba(0,0,0,.15);
        }

        .navbar-brand{
            font-size:22px;
            font-weight:700;
            color:white !important;
        }

        .navbar-brand:hover{
            color:#dbeafe !important;
        }

        .navbar .btn{
            border-radius:10px;
            font-weight:600;
            padding:7px 15px;
        }

        .btn-menu{
            background:white;
            color:#2563eb;
            border:none;
        }

        .btn-menu:hover{
            background:#e0e7ff;
            color:#1e3a8a;
        }

        .btn-pdf{
            background:#f59e0b;
            color:white;
            border:none;
        }

        .btn-pdf:hover{
            background:#d97706;
            color:white;
        }

        .btn-logout{
            background:#ef4444;
            color:white;
            border:none;
        }

        .btn-logout:hover{
            background:#dc2626;
            color:white;
        }

        .content-card{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
            margin-bottom:30px;
        }

        .alert{
            border-radius:12px;
        }

        footer{
            text-align:center;
            color:#6b7280;
            padding:20px 0;
            font-size:14px;
        }
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="{{ route('reservasis.index') }}">
            ⚽ Reservasi Futsal
        </a>

        @auth

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('reservasis.index') }}" class="btn btn-menu">
                📅 Reservasi
            </a>

            @if(auth()->user()->role === 'admin_lapangan')

                <a href="{{ route('lapangans.index') }}" class="btn btn-menu">
                    🏟 Data Lapangan
                </a>

                <a href="{{ route('laporan.reservasi.pdf') }}" class="btn btn-pdf">
                    📄 Cetak PDF
                </a>

            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="btn btn-logout">
                    🚪 Logout
                </button>

            </form>

        </div>

        @endauth

    </div>

</nav>

<div class="container mt-4">

    @if(session('success'))

        <div class="alert alert-success shadow-sm">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger shadow-sm">

            {{ session('error') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger shadow-sm">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="content-card">

        @yield('content')

    </div>

</div>

<footer>

    © {{ date('Y') }} Sistem Reservasi Lapangan Futsal |
    Dibuat dengan Laravel 11

</footer>

</body>
</html>