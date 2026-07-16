@extends('layouts.app')

@section('content')
<style>
    body{
        background: linear-gradient(135deg,#0f172a,#1e3a8a,#3b82f6);
        min-height:100vh;
    }

    .page-card{
        background:#fff;
        border:none;
        border-radius:20px;
        box-shadow:0 15px 40px rgba(0,0,0,.25);
        overflow:hidden;
    }

    .page-header{
        background:linear-gradient(90deg,#2563eb,#1d4ed8);
        color:white;
        padding:25px 30px;
    }

    .page-header h3{
        margin:0;
        font-weight:700;
    }

    .btn-add{
        background:#fff;
        color:#2563eb;
        font-weight:600;
        border-radius:10px;
        padding:10px 18px;
        border:none;
    }

    .btn-add:hover{
        background:#f3f4f6;
        color:#1d4ed8;
    }

    .table{
        margin-bottom:0;
    }

    .table thead{
        background:#f8fafc;
    }

    .table th{
        color:#1e3a8a;
        font-weight:700;
        text-align:center;
        vertical-align:middle;
    }

    .table td{
        vertical-align:middle;
    }

    .table tbody tr:hover{
        background:#f8fbff;
    }

    .lapangan-img{
        width:120px;
        height:80px;
        object-fit:cover;
        border-radius:12px;
        border:2px solid #e5e7eb;
    }

    .btn-edit{
        background:#f59e0b;
        color:white;
        border:none;
        border-radius:8px;
        padding:6px 15px;
    }

    .btn-edit:hover{
        background:#d97706;
        color:white;
    }

    .btn-delete{
        background:#ef4444;
        color:white;
        border:none;
        border-radius:8px;
        padding:6px 15px;
    }

    .btn-delete:hover{
        background:#dc2626;
        color:white;
    }

    .price{
        font-weight:bold;
        color:#2563eb;
    }

    .empty-photo{
        color:#9ca3af;
        font-style:italic;
    }
</style>

<div class="container py-5">

    <div class="card page-card">

        <div class="page-header d-flex justify-content-between align-items-center">

            <h3>⚽ Data Lapangan Futsal</h3>

            <a href="{{ route('lapangans.create') }}" class="btn btn-add">
                + Tambah Lapangan
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th width="70">No</th>
                        <th width="160">Foto</th>
                        <th>Nama Lapangan</th>
                        <th width="180">Harga / Jam</th>
                        <th width="180">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($lapangans as $lapangan)

                    <tr>

                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="text-center">

                            @if($lapangan->foto_lapangan)

                                <img
                                    src="{{ asset('storage/' . $lapangan->foto_lapangan) }}"
                                    class="lapangan-img">

                            @else

                                <span class="empty-photo">
                                    Tidak ada foto
                                </span>

                            @endif

                        </td>

                        <td>
                            <strong>{{ $lapangan->nama_lapangan }}</strong>
                        </td>

                        <td class="text-center">
                            <span class="price">
                                Rp {{ number_format($lapangan->harga_per_jam,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">

                            <a href="{{ route('lapangans.edit', $lapangan->id) }}"
                               class="btn btn-edit btn-sm">
                                ✏ Edit
                            </a>

                            <form
                                action="{{ route('lapangans.destroy', $lapangan->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-delete btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    🗑 Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            <h5 class="text-muted">
                                Belum ada data lapangan.
                            </h5>

                            <a href="{{ route('lapangans.create') }}"
                               class="btn btn-primary mt-3">

                                Tambah Lapangan Pertama

                            </a>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection