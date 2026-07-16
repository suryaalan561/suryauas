@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Reservasi</h3>

    @if(auth()->user()->role === 'member')
        <a href="{{ route('reservasis.create') }}" class="btn btn-success">Buat Reservasi</a>
    @endif
</div>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        @if(auth()->user()->role === 'admin_lapangan')
            <th>Member</th>
        @endif
        <th>Lapangan</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Durasi</th>
        <th>Total Bayar</th>
        <th>Bukti</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($reservasis as $reservasi)
    <tr>
        <td>{{ $loop->iteration }}</td>

        @if(auth()->user()->role === 'admin_lapangan')
            <td>{{ $reservasi->user->name }}</td>
        @endif

        <td>{{ $reservasi->lapangan->nama_lapangan }}</td>
        <td>{{ $reservasi->tanggal }}</td>
        <td>{{ $reservasi->jam_mulai }}</td>
        <td>{{ $reservasi->durasi }} jam</td>
        <td>Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</td>
        <td>
            @if($reservasi->bukti_transfer)
                <a href="{{ asset('storage/' . $reservasi->bukti_transfer) }}" target="_blank">
                    Lihat Bukti
                </a>
            @else
                Belum ada
            @endif
        </td>
        <td>{{ $reservasi->status }}</td>
        <td>
            @if(auth()->user()->role === 'member' && !$reservasi->bukti_transfer)
                <a href="{{ route('reservasis.upload.form', $reservasi->id) }}" class="btn btn-primary btn-sm">
                    Upload Bukti
                </a>
            @endif

            @can('ubah-status-reservasi')
                <form action="{{ route('reservasis.status', $reservasi->id) }}" method="POST">
                    @csrf
                    <select name="status" class="form-control mb-1">
                        <option value="Dikonfirmasi">Dikonfirmasi</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Dibatalkan">Dibatalkan</option>
                    </select>
                    <button class="btn btn-warning btn-sm">Ubah Status</button>
                </form>
            @endcan
        </td>
    </tr>
    @endforeach
</table>
@endsection