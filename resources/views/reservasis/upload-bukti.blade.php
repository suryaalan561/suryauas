@extends('layouts.app')

@section('content')
<h3>Upload Bukti Transfer</h3>

<div class="card mb-3">
    <div class="card-body">
        <p><b>Lapangan:</b> {{ $reservasi->lapangan->nama_lapangan }}</p>
        <p><b>Tanggal:</b> {{ $reservasi->tanggal }}</p>
        <p><b>Total Bayar:</b> Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</p>
    </div>
</div>

<form action="{{ route('reservasis.upload', $reservasi->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Bukti Transfer</label>
        <input type="file" name="bukti_transfer" class="form-control" required>
        <small>Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
    </div>

    <button class="btn btn-success">Upload</button>
    <a href="{{ route('reservasis.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection