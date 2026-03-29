<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 3</title>
</head>

<body>
    <h2>Soal 3: Harga Barang</h2>
    <p>Harga untuk tipe barang A adalah Rp. 99.900,-. Jika membeli dalam jumlah lebih dari 50 maka akan mendapatkan diskon 5% dan jika membeli di hari Senin atau Kamis maka akan mendapatkan diskon tambahan sebesar 10%.
        Harga untuk tipe barang B adalah Rp. 49.900,-. Jika membeli barang dalam jumlah lebih dari 100 maka akan mendapatkan diskon 10% dan jika membeli di hari Jumat maka akan mendapat diskon tambahan 5%.
    </p>

    <form method="POST" action="{{ route('soal3') }}">
        @csrf
        <div>
            <label for="tipe">Tipe Barang:</label>
            <select name="tipe" id="tipe">
                <option value="A">Barang A (Rp. 99.900)</option>
                <option value="B">Barang B (Rp. 49.900)</option>
            </select>
        </div>

        <div>
            <label for="jumlah">Jumlah Barang:</label>
            <input type="number" name="jumlah" id="jumlah">
        </div>

        <div>
            <label for="hari">Hari Pembelian</label>
            <select name="hari" id="hari">
                <option value="senin">Senin</option>
                <option value="selasa">Selasa</option>
                <option value="rabu">Rabu</option>
                <option value="kamis">Kamis</option>
                <option value="jumat">Jumat</option>
                <option value="sabtu">Sabtu</option>
                <option value="minggu">Minggu</option>
            </select>
        </div>

        <button type="submit">Hitung</button>
    </form>

    @if ($hasil)
    <h4>Hasil Pembelian</h4>
    <p><strong>Tipe: </strong> {{ $hasil['tipe'] == 'A' ? 'Barang A' : 'Barang B'}}</p>
    <p><strong>Harga: </strong> {{ $hasil['tipe'] == 'A' ? 'Rp. 99.900' : 'Rp. 49.900' }}</p>
    <p><strong>Jumlah: </strong> {{ $hasil['jumlah'] }}</p>
    <p><strong>Hari Pembelian: </strong> {{ ucwords($hasil['hari']) }}</p>
    <p><strong>Total:</strong> {{ 'Rp. ' . number_format($hasil['total'], 0, ',', '.') }}</p>
    @endif

    <br>
    <a href="{{ route('test') }}">Kembali ke menu awal</a>
</body>

</html>
