@extends('layouts.app')

@section('content')
<h3>Buat Reservasi Lapangan</h3>

<form action="{{ route('reservasis.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Pilih Lapangan</label>
        <select name="lapangan_id" id="lapangan_id" class="form-control" required>
            <option value="">-- Pilih Lapangan --</option>
            @foreach($lapangans as $lapangan)
                <option value="{{ $lapangan->id }}" data-harga="{{ $lapangan->harga_per_jam }}">
                    {{ $lapangan->nama_lapangan }} - Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Durasi / Jam</label>
        <input type="number" name="durasi" id="durasi" class="form-control" min="1" required>
    </div>

    <div class="alert alert-info">
        Total Bayar: <b id="totalText">Rp 0</b>
        <br>
        <small>
            Sabtu/Minggu tambah 50%. Durasi minimal 3 jam mendapat diskon 10%.
        </small>
    </div>

    <button class="btn btn-success">Simpan Reservasi</button>
    <a href="{{ route('reservasis.index') }}" class="btn btn-secondary">Kembali</a>
</form>

<script>
    const lapangan = document.getElementById('lapangan_id');
    const tanggal = document.getElementById('tanggal');
    const durasi = document.getElementById('durasi');
    const totalText = document.getElementById('totalText');

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(angka);
    }

    function hitungTotal() {
        let selected = lapangan.options[lapangan.selectedIndex];
        let harga = parseInt(selected.getAttribute('data-harga')) || 0;
        let jumlahDurasi = parseInt(durasi.value) || 0;
        let total = 0;

        if (tanggal.value) {
            let hari = new Date(tanggal.value).getDay();

            if (hari === 0 || hari === 6) {
                harga = harga + (harga * 50 / 100);
            }
        }

        total = harga * jumlahDurasi;

        if (jumlahDurasi >= 3) {
            total = total - (total * 10 / 100);
        }

        totalText.innerText = formatRupiah(total);
    }

    lapangan.addEventListener('change', hitungTotal);
    tanggal.addEventListener('change', hitungTotal);
    durasi.addEventListener('input', hitungTotal);
</script>
@endsection