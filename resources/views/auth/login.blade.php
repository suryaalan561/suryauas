@extends('layouts.app')

@section('content')
<style>
    body{
        background: linear-gradient(135deg,#0f172a,#1e3a8a,#3b82f6);
        min-height:100vh;
    }

    .login-card{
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
        flex-direction:column;
        justify-content:center;
        align-items:center;
        padding:40px;
        min-height:550px;
    }

    .left-panel h2{
        font-weight:bold;
    }

    .left-panel p{
        opacity:.9;
        text-align:center;
    }

    .login-form{
        padding:50px;
        background:#fff;
    }

    .login-title{
        font-weight:bold;
        color:#2563eb;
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

    .btn-login{
        background:#2563eb;
        color:#fff;
        border:none;
        border-radius:10px;
        padding:12px;
        font-weight:bold;
        transition:.3s;
    }

    .btn-login:hover{
        background:#1d4ed8;
        color:#fff;
        transform:translateY(-2px);
    }

    .demo-box{
        background:#f8f9fa;
        border-left:5px solid #2563eb;
        padding:15px;
        border-radius:10px;
        margin-top:20px;
    }

    .demo-title{
        color:#2563eb;
        font-weight:bold;
    }

    @media(max-width:768px){
        .left-panel{
            display:none;
        }

        .login-form{
            padding:30px;
        }
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">

        <div class="col-lg-10">
            <div class="card login-card">

                <div class="row g-0">

                    <!-- Panel Kiri -->
                    <div class="col-lg-6">
                        <div class="left-panel">

                            <div class="text-center">
                                <div style="font-size:70px;">⚽</div>

                                <h2 class="mt-3">
                                    Futsal Reservation
                                </h2>

                                <p class="mt-3">
                                    Booking lapangan futsal kini lebih mudah,
                                    cepat, dan praktis.
                                </p>

                                <hr class="w-50">

                                <p>
                                    ✔ Booking Online <br>
                                    ✔ Jadwal Real Time <br>
                                    ✔ Mudah & Cepat
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Form Login -->
                    <div class="col-lg-6">

                        <div class="login-form">

                            <h3 class="login-title">
                                Selamat Datang 👋
                            </h3>

                            <p class="text-muted mb-4">
                                Silakan login untuk melanjutkan.
                            </p>

                            <form action="{{ route('login.process') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Masukkan email"
                                        required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">
                                        Password
                                    </label>

                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Masukkan password"
                                        required>
                                </div>

                                <button type="submit" class="btn btn-login w-100">
                                    Login
                                </button>

                            </form>

                            <div class="demo-box">

                                <h6 class="demo-title mb-3">
                                    Akun Demo
                                </h6>

                                <small>
                                    <strong>Admin</strong><br>
                                    admin@lapangan.com<br>
                                    Password : 12345678
                                </small>

                                <hr>

                                <small>
                                    <strong>Member</strong><br>
                                    member@lapangan.com<br>
                                    Password : 12345678
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>
@endsection