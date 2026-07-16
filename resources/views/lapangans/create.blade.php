@extends('layouts.app')

@section('content')
<style>
    body{
        background: linear-gradient(135deg,#0f172a,#1e3a8a,#3b82f6);
        min-height:100vh;
    }

    .custom-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 15px 40px rgba(0,0,0,.25);
    }

    .left-panel{
        background:
        linear-gradient(rgba(15,23,42,.75),rgba(15,23,42,.75)),
        url('https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=1000&q=80');
        background-size:cover;
        background-position:center;
        color:white;
        display:flex;
        justify-content:center;
        align-items:center;
        min-height:600px;
        padding:40px;
        text-align:center;
    }

    .left-panel h2{
        font-weight:bold;
        margin-top:15px;
    }

    .left-panel p{
        opacity:.9;
    }

    .form-panel{
        background:#fff;
        padding:45px;
    }

    .page-title{
        color:#2563eb;
        font-weight:700;
    }

    .form-control{
        border-radius:10px;
        padding:12px;
        border:1px solid #d1d5db;
    }

    .form-control:focus{
        border-color:#2563eb;
        box-shadow:0 0 0 .2rem rgba(37,99,235,.2);
    }

    .btn-save{
        background:#2563eb;
        color:white;
        border:none;
        border-radius:10px;
        padding:12px;
        font-weight:600;
        transition:.3s;
    }

    .btn-save:hover{
        background:#1d4ed8;
        color:white;
    }

    .btn-back{
        border-radius:10px;
        padding:12px;
        font-weight:600;
    }

    @media(max-width:768px){

        .left-panel{
            display:none;
        }

        .form-panel{
            padding:30px;
        }

    }
</style>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-11">

            <div class="card custom-card">

                <div class="row g-0">

                    <!-- Panel Kiri -->
                    <div class="col-lg-5">

                        <div class="left-panel">

                            <div>

                                <div style="font-size:70px;">⚽</div>

                                <h2>Tambah Lapangan</h2>

                                <p class="mt-3">
                                    Tambahkan data lapangan futsal agar
                                    dapat dipesan oleh pelanggan melalui
                                    sistem reservasi.
                                </p>

                                <hr class="w-50 mx-auto">

                                <p>
                                    ✔ Kelola Data Lapangan<br>
                                    ✔ Upload Foto Lapangan<br>
                                    ✔ Atur Harga Sewa
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Form -->
                    <div class="col-lg-7">

                        <div class="form-panel">

                            <h3 class="page-title">
                                Tambah Data Lapangan
                            </h3>

                            <p class="text-muted mb-4">
                                Lengkapi informasi lapangan di bawah ini.
                            </p>

                            <form action="{{ route('lapangans.store') }}" method="POST" enctype="multipart/form-data">

                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">
                                        Nama Lapangan
                                    </label>

                                    <input
                                        type="text"
                                        name="nama_lapangan"
                                        class="form-control"
                                        placeholder="Contoh : Lapangan A"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Harga Per Jam
                                    </label>

                                    <input
                                        type="number"
                                        name="harga_per_jam"
                                        class="form-control"
                                        placeholder="Contoh : 150000"
                                        required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">
                                        Foto Lapangan
                                    </label>

                                    <input
                                        type="file"
                                        name="foto_lapangan"
                                        class="form-control">
                                </div>

                                <div class="d-flex gap-2">

                                    <button type="submit" class="btn btn-save flex-fill">
                                        💾 Simpan Data
                                    </button>

                                    <a href="{{ route('lapangans.index') }}" class="btn btn-secondary btn-back flex-fill">
                                        ← Kembali
                                    </a>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection